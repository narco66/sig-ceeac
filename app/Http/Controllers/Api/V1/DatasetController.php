<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\WorkflowStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\V1\DatasetResource;
use App\Models\Dataset;
use App\Models\LayerCategory;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DatasetController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Dataset::class);

        $query = Dataset::query()
            ->with(['category:id,name', 'owner:id,name', 'countries:id,name,iso2'])
            ->when($request->input('format'), fn($q, $v) => $q->where('format', $v))
            ->when($request->input('access_type'), fn($q, $v) => $q->where('access_type', $v))
            ->when($request->input('category_id'), fn($q, $v) => $q->where('category_id', $v))
            ->when($request->input('search'), fn($q, $v) =>
                $q->where(fn($s) =>
                    $s->where('title', 'ilike', "%{$v}%")
                      ->orWhere('code', 'ilike', "%{$v}%")
                      ->orWhere('description', 'ilike', "%{$v}%")
                )
            );

        // Non-admin users only see published datasets
        if (! $request->user()->hasAnyRole(['super-admin', 'admin'])) {
            $query->where('status', WorkflowStatus::Published->value);
        } elseif ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $datasets = $query->latest()->paginate($request->integer('per_page', 25));

        return DatasetResource::collection($datasets);
    }

    public function show(Dataset $dataset): DatasetResource
    {
        $this->authorize('view', $dataset);

        $dataset->load(['category', 'owner:id,name', 'countries:id,name,iso2', 'organisation:id,name,acronym', 'layers:id,name,code']);

        $dataset->increment('view_count');

        return new DatasetResource($dataset);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Dataset::class);

        $data = $request->validate([
            'title'                => 'required|string|max:250',
            'code'                 => 'required|string|max:60|unique:datasets,code',
            'description'          => 'nullable|string|max:5000',
            'keywords'             => 'nullable|array',
            'keywords.*'           => 'string|max:100',
            'lineage'              => 'nullable|string|max:5000',
            'data_quality'         => 'nullable|string|max:2000',
            'format'               => 'required|in:shapefile,geojson,gpkg,kml,kmz,csv,xlsx,geotiff,netcdf,wms,wfs,api,other',
            'access_type'          => 'required|in:open,restricted,confidential',
            'category_id'          => 'nullable|exists:layer_categories,id',
            'organisation_id'      => 'nullable|exists:organisations,id',
            'sensitivity_level_id' => 'nullable|exists:sensitivity_levels,id',
            'source_organisation'  => 'nullable|string|max:200',
            'license'              => 'nullable|string|max:100',
            'language'             => 'nullable|string|max:10',
            'data_start_date'      => 'nullable|date',
            'data_end_date'        => 'nullable|date|after_or_equal:data_start_date',
            'publication_date'     => 'nullable|date',
            'spatial_resolution_m' => 'nullable|numeric|min:0',
            'feature_count'        => 'nullable|integer|min:0',
            'bbox_min_x'           => 'nullable|numeric|between:-180,180',
            'bbox_min_y'           => 'nullable|numeric|between:-90,90',
            'bbox_max_x'           => 'nullable|numeric|between:-180,180',
            'bbox_max_y'           => 'nullable|numeric|between:-90,90',
            'countries'            => 'nullable|array',
            'countries.*'          => 'exists:countries,id',
            'layers'               => 'nullable|array',
            'layers.*'             => 'exists:sig_layers,id',
        ]);

        $countries = $data['countries'] ?? [];
        $layers    = $data['layers'] ?? [];
        unset($data['countries'], $data['layers']);

        $data['owner_id'] = $request->user()->id;
        $data['status']   = WorkflowStatus::Draft->value;
        $data['version']  = 1;
        $data['language'] = $data['language'] ?? 'fr';

        $dataset = Dataset::create($data);
        $dataset->countries()->sync($countries);
        $dataset->layers()->sync($layers);

        $dataset->load(['category:id,name', 'owner:id,name', 'countries:id,name,iso2']);

        return (new DatasetResource($dataset))->response()->setStatusCode(201);
    }

    public function update(Request $request, Dataset $dataset): DatasetResource
    {
        $this->authorize('update', $dataset);

        $data = $request->validate([
            'title'                => 'sometimes|required|string|max:250',
            'code'                 => ['sometimes', 'required', 'string', 'max:60', Rule::unique('datasets', 'code')->ignore($dataset->id)],
            'description'          => 'nullable|string|max:5000',
            'keywords'             => 'nullable|array',
            'keywords.*'           => 'string|max:100',
            'lineage'              => 'nullable|string|max:5000',
            'data_quality'         => 'nullable|string|max:2000',
            'format'               => 'sometimes|required|in:shapefile,geojson,gpkg,kml,kmz,csv,xlsx,geotiff,netcdf,wms,wfs,api,other',
            'access_type'          => 'sometimes|required|in:open,restricted,confidential',
            'category_id'          => 'nullable|exists:layer_categories,id',
            'organisation_id'      => 'nullable|exists:organisations,id',
            'sensitivity_level_id' => 'nullable|exists:sensitivity_levels,id',
            'source_organisation'  => 'nullable|string|max:200',
            'license'              => 'nullable|string|max:100',
            'language'             => 'nullable|string|max:10',
            'data_start_date'      => 'nullable|date',
            'data_end_date'        => 'nullable|date|after_or_equal:data_start_date',
            'publication_date'     => 'nullable|date',
            'spatial_resolution_m' => 'nullable|numeric|min:0',
            'feature_count'        => 'nullable|integer|min:0',
            'bbox_min_x'           => 'nullable|numeric|between:-180,180',
            'bbox_min_y'           => 'nullable|numeric|between:-90,90',
            'bbox_max_x'           => 'nullable|numeric|between:-180,180',
            'bbox_max_y'           => 'nullable|numeric|between:-90,90',
            'countries'            => 'nullable|array',
            'countries.*'          => 'exists:countries,id',
            'layers'               => 'nullable|array',
            'layers.*'             => 'exists:sig_layers,id',
        ]);

        $countries = $data['countries'] ?? null;
        $layers    = $data['layers'] ?? null;
        unset($data['countries'], $data['layers']);

        $dataset->update($data);

        if ($countries !== null) {
            $dataset->countries()->sync($countries);
        }
        if ($layers !== null) {
            $dataset->layers()->sync($layers);
        }

        $dataset->load(['category:id,name', 'owner:id,name', 'countries:id,name,iso2', 'organisation:id,name,acronym']);

        return new DatasetResource($dataset);
    }

    public function destroy(Dataset $dataset)
    {
        $this->authorize('delete', $dataset);

        if ($dataset->file_path) {
            Storage::disk('local')->delete($dataset->file_path);
        }

        $dataset->delete();

        return response()->noContent();
    }
}
