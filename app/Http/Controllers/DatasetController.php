<?php

namespace App\Http\Controllers;

use App\Enums\WorkflowStatus;
use App\Http\Requests\DatasetRequest;
use App\Models\Country;
use App\Models\Dataset;
use App\Models\LayerCategory;
use App\Models\Organisation;
use App\Models\SensitivityLevel;
use App\Models\SigLayer;
use Illuminate\Http\Request;

class DatasetController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Dataset::class);

        $query = Dataset::with(['owner', 'organisation', 'category', 'sensitivityLevel'])
            ->orderByDesc('updated_at');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('title', 'ilike', "%{$s}%")
                  ->orWhere('code', 'ilike', "%{$s}%")
                  ->orWhere('description', 'ilike', "%{$s}%");
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('format')) {
            $query->where('format', $request->format);
        }
        if ($request->filled('access_type')) {
            $query->where('access_type', $request->access_type);
        }

        $datasets    = $query->paginate(20)->withQueryString();
        $statuses    = WorkflowStatus::cases();
        $formats     = $this->formats();
        $accessTypes = $this->accessTypes();

        return view('datasets.index', compact('datasets', 'statuses', 'formats', 'accessTypes'));
    }

    public function create()
    {
        $this->authorize('create', Dataset::class);

        return view('datasets.create', $this->formData());
    }

    public function store(DatasetRequest $request)
    {
        $this->authorize('create', Dataset::class);

        $data = $request->validated();
        $countries = $data['countries'] ?? [];
        $layers    = $data['layers'] ?? [];
        unset($data['countries'], $data['layers']);

        $data['owner_id'] = auth()->id();
        $data['status']   = WorkflowStatus::Draft->value;
        $data['version']  = 1;
        $data['language'] = $data['language'] ?? 'fr';

        $dataset = Dataset::create($data);
        $dataset->countries()->sync($countries);
        $dataset->layers()->sync($layers);

        return redirect()->route('datasets.show', $dataset)
            ->with('success', "Jeu de données « {$dataset->title} » créé.");
    }

    public function show(Dataset $dataset)
    {
        $this->authorize('view', $dataset);

        $dataset->load([
            'owner',
            'organisation',
            'category.domain',
            'sensitivityLevel',
            'countries',
            'layers',
            'workflowHistory.user',
            'parentVersion',
        ]);

        return view('datasets.show', compact('dataset'));
    }

    public function edit(Dataset $dataset)
    {
        $this->authorize('update', $dataset);

        return view('datasets.edit', array_merge(['dataset' => $dataset], $this->formData()));
    }

    public function update(DatasetRequest $request, Dataset $dataset)
    {
        $this->authorize('update', $dataset);

        $data = $request->validated();
        $countries = $data['countries'] ?? [];
        $layers    = $data['layers'] ?? [];
        unset($data['countries'], $data['layers']);

        $dataset->update($data);
        $dataset->countries()->sync($countries);
        $dataset->layers()->sync($layers);

        return redirect()->route('datasets.show', $dataset)
            ->with('success', "Jeu de données « {$dataset->title} » mis à jour.");
    }

    public function destroy(Dataset $dataset)
    {
        $this->authorize('delete', $dataset);

        $title = $dataset->title;
        $dataset->delete();

        return redirect()->route('datasets.index')
            ->with('success', "Jeu de données « {$title} » supprimé.");
    }

    public function transition(Request $request, Dataset $dataset)
    {
        $this->authorize('transition', $dataset);

        $request->validate([
            'status'  => 'required|string',
            'comment' => 'nullable|string|max:1000',
        ]);

        try {
            $newStatus = WorkflowStatus::from($request->status);
            $dataset->transitionWorkflowTo($newStatus, $request->comment);

            return back()->with('success', "Statut mis à jour : {$newStatus->label()}");
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // ── Helpers ─────────────────────────────────────────────────────────────

    private function formData(): array
    {
        return [
            'categories'       => LayerCategory::with('domain')->orderBy('name')->get(),
            'organisations'    => Organisation::active()->orderBy('name')->get(),
            'sensitivityLevels'=> SensitivityLevel::orderBy('access_level')->orderBy('name')->get(),
            'countries'        => Country::members()->orderBy('name')->get(),
            'layers'           => SigLayer::where('status', WorkflowStatus::Published->value)
                                     ->orderBy('name')->get(),
            'formats'          => $this->formats(),
            'accessTypes'      => $this->accessTypes(),
        ];
    }

    private function formats(): array
    {
        return [
            'shapefile' => 'Shapefile (.shp)',
            'geojson'   => 'GeoJSON (.geojson)',
            'gpkg'      => 'GeoPackage (.gpkg)',
            'kml'       => 'KML (.kml)',
            'kmz'       => 'KMZ (.kmz)',
            'csv'       => 'CSV (.csv)',
            'xlsx'      => 'Excel (.xlsx)',
            'geotiff'   => 'GeoTIFF (.tif)',
            'netcdf'    => 'NetCDF (.nc)',
            'wms'       => 'Service WMS',
            'wfs'       => 'Service WFS',
            'api'       => 'API REST',
            'other'     => 'Autre',
        ];
    }

    private function accessTypes(): array
    {
        return [
            'open'         => ['label' => 'Ouvert', 'color' => 'success', 'icon' => 'bi-unlock'],
            'restricted'   => ['label' => 'Restreint', 'color' => 'warning', 'icon' => 'bi-lock'],
            'confidential' => ['label' => 'Confidentiel', 'color' => 'danger', 'icon' => 'bi-shield-lock'],
        ];
    }
}
