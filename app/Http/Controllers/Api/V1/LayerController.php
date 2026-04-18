<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\WorkflowStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\V1\LayerResource;
use App\Models\LayerCategory;
use App\Models\SigLayer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

class LayerController extends Controller
{
    // ── Lecture publique ─────────────────────────────────────────────────────

    public function index(Request $request): AnonymousResourceCollection
    {
        $layers = SigLayer::query()
            ->published()
            ->public()
            ->with(['category:id,name', 'crs:id,code,name', 'organisation:id,name,acronym'])
            ->when($request->input('category_id'), fn($q, $v) => $q->where('category_id', $v))
            ->when($request->input('geometry_type'), fn($q, $v) => $q->where('geometry_type', $v))
            ->when($request->input('search'), fn($q, $v) =>
                $q->where(fn($s) =>
                    $s->where('name', 'ilike', "%{$v}%")
                      ->orWhere('code', 'ilike', "%{$v}%")
                      ->orWhere('abstract', 'ilike', "%{$v}%")
                )
            )
            ->latest('updated_at')
            ->paginate($request->integer('per_page', 25));

        return LayerResource::collection($layers);
    }

    public function show(SigLayer $layer): LayerResource|JsonResponse
    {
        // Accès public : published + is_public
        if (! $layer->is_public || $layer->status !== WorkflowStatus::Published->value) {
            // Accès authentifié via Sanctum accepté aussi
            if (! request()->user()?->can('view', $layer)) {
                abort(404);
            }
        }

        $layer->load([
            'category:id,name',
            'crs:id,code,name,epsg_code',
            'organisation:id,name,acronym',
            'owner:id,name',
            'countries:id,name,iso2',
            'ogcServices:id,sig_layer_id,service_type,capabilities_url,is_active',
        ]);

        return new LayerResource($layer);
    }

    // ── Écriture (auth:sanctum + permissions) ────────────────────────────────

    public function store(Request $request): LayerResource|JsonResponse
    {
        if (! $request->user()->can('create', SigLayer::class)) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'code'                 => 'required|string|max:50|unique:sig_layers,code',
            'name'                 => 'required|string|max:255',
            'name_en'              => 'nullable|string|max:255',
            'abstract'             => 'nullable|string|max:5000',
            'geometry_type'        => 'required|in:POINT,LINESTRING,POLYGON,MULTIPOINT,MULTILINESTRING,MULTIPOLYGON,RASTER',
            'source_type'          => 'required|in:vector,raster,wms,wfs,wmts,xyz,csv,geojson,other',
            'category_id'          => 'nullable|exists:layer_categories,id',
            'organisation_id'      => 'nullable|exists:organisations,id',
            'crs_id'               => 'nullable|exists:coordinate_reference_systems,id',
            'sensitivity_level_id' => 'nullable|exists:sensitivity_levels,id',
            'is_public'            => 'boolean',
            'is_queryable'         => 'boolean',
            'is_downloadable'      => 'boolean',
            'geoserver_workspace'  => 'nullable|string|max:100',
            'geoserver_store'      => 'nullable|string|max:100',
            'geoserver_layer'      => 'nullable|string|max:100',
            'default_style'        => 'nullable|string|max:100',
            'bbox_min_x'           => 'nullable|numeric|between:-180,180',
            'bbox_min_y'           => 'nullable|numeric|between:-90,90',
            'bbox_max_x'           => 'nullable|numeric|between:-180,180',
            'bbox_max_y'           => 'nullable|numeric|between:-90,90',
            'data_date'            => 'nullable|date',
            'source_url'           => 'nullable|url|max:500',
            'countries'            => 'nullable|array',
            'countries.*'          => 'exists:countries,id',
        ]);

        $countries = $validated['countries'] ?? [];
        unset($validated['countries']);

        $layer = SigLayer::create(array_merge($validated, [
            'owner_id' => $request->user()->id,
            'status'   => WorkflowStatus::Draft->value,
        ]));

        if ($countries) {
            $layer->countries()->sync($countries);
        }

        $layer->load(['category:id,name', 'crs:id,code,name', 'organisation:id,name,acronym']);

        return (new LayerResource($layer))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, SigLayer $layer): LayerResource|JsonResponse
    {
        if (! $request->user()->can('update', $layer)) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'code'                 => ['sometimes', 'required', 'string', 'max:50', Rule::unique('sig_layers', 'code')->ignore($layer->id)],
            'name'                 => 'sometimes|required|string|max:255',
            'name_en'              => 'nullable|string|max:255',
            'abstract'             => 'nullable|string|max:5000',
            'geometry_type'        => 'sometimes|required|in:POINT,LINESTRING,POLYGON,MULTIPOINT,MULTILINESTRING,MULTIPOLYGON,RASTER',
            'source_type'          => 'sometimes|required|in:vector,raster,wms,wfs,wmts,xyz,csv,geojson,other',
            'category_id'          => 'nullable|exists:layer_categories,id',
            'organisation_id'      => 'nullable|exists:organisations,id',
            'crs_id'               => 'nullable|exists:coordinate_reference_systems,id',
            'sensitivity_level_id' => 'nullable|exists:sensitivity_levels,id',
            'is_public'            => 'boolean',
            'is_queryable'         => 'boolean',
            'is_downloadable'      => 'boolean',
            'geoserver_workspace'  => 'nullable|string|max:100',
            'geoserver_store'      => 'nullable|string|max:100',
            'geoserver_layer'      => 'nullable|string|max:100',
            'default_style'        => 'nullable|string|max:100',
            'bbox_min_x'           => 'nullable|numeric|between:-180,180',
            'bbox_min_y'           => 'nullable|numeric|between:-90,90',
            'bbox_max_x'           => 'nullable|numeric|between:-180,180',
            'bbox_max_y'           => 'nullable|numeric|between:-90,90',
            'data_date'            => 'nullable|date',
            'source_url'           => 'nullable|url|max:500',
            'countries'            => 'nullable|array',
            'countries.*'          => 'exists:countries,id',
        ]);

        $countries = $validated['countries'] ?? null;
        unset($validated['countries']);

        $layer->update($validated);

        if ($countries !== null) {
            $layer->countries()->sync($countries);
        }

        $layer->load(['category:id,name', 'crs:id,code,name', 'organisation:id,name,acronym']);

        return new LayerResource($layer);
    }

    public function destroy(Request $request, SigLayer $layer): JsonResponse
    {
        if (! $request->user()->can('delete', $layer)) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $layer->delete();

        return response()->json(['message' => 'Couche supprimée.'], 200);
    }
}
