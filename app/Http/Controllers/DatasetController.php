<?php

namespace App\Http\Controllers;

use App\Enums\WorkflowStatus;
use App\Exports\DatasetsExport;
use App\Http\Controllers\Concerns\DispatchesWorkflowNotifications;
use App\Http\Requests\DatasetRequest;
use App\Models\Country;
use App\Models\Dataset;
use App\Models\LayerCategory;
use App\Models\Organisation;
use App\Models\SensitivityLevel;
use App\Models\SigLayer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class DatasetController extends Controller
{
    use DispatchesWorkflowNotifications;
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
        if ($request->filled('status'))      { $query->where('status', $request->status); }
        if ($request->filled('format'))      { $query->where('format', $request->format); }
        if ($request->filled('access_type')) { $query->where('access_type', $request->access_type); }
        if ($request->filled('category_id')) { $query->where('category_id', $request->category_id); }

        $datasets    = $query->paginate(20)->withQueryString();
        $statuses    = WorkflowStatus::cases();
        $formats     = $this->formats();
        $accessTypes = $this->accessTypes();
        $categories  = LayerCategory::orderBy('name')->get();

        return view('datasets.index', compact('datasets', 'statuses', 'formats', 'accessTypes', 'categories'));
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
        unset($data['countries'], $data['layers'], $data['dataset_file']);

        // Convertir keywords (chaîne CSV → tableau JSON)
        if (isset($data['keywords']) && is_string($data['keywords'])) {
            $data['keywords'] = array_values(array_filter(array_map('trim', explode(',', $data['keywords']))));
        }

        $data['owner_id'] = auth()->id();
        $data['status']   = WorkflowStatus::Draft->value;
        $data['version']  = 1;
        $data['language'] = $data['language'] ?? 'fr';

        // Upload fichier
        if ($request->hasFile('dataset_file')) {
            $file = $request->file('dataset_file');
            $path = $file->store("datasets/files", 'local');
            $data['file_path']          = $path;
            $data['file_original_name'] = $file->getClientOriginalName();
            $data['file_mime_type']     = $file->getMimeType();
            $data['file_size_bytes']    = $file->getSize();
            $data['file_hash']          = hash_file('sha256', $file->getRealPath());
        }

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
            'owner', 'organisation', 'category.domain',
            'sensitivityLevel', 'countries', 'layers',
            'workflowHistory.user', 'parentVersion',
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
        unset($data['countries'], $data['layers'], $data['dataset_file']);

        if (isset($data['keywords']) && is_string($data['keywords'])) {
            $data['keywords'] = array_values(array_filter(array_map('trim', explode(',', $data['keywords']))));
        }

        // Remplacement du fichier
        if ($request->hasFile('dataset_file')) {
            if ($dataset->file_path) {
                Storage::disk('local')->delete($dataset->file_path);
            }
            $file = $request->file('dataset_file');
            $path = $file->store("datasets/files", 'local');
            $data['file_path']          = $path;
            $data['file_original_name'] = $file->getClientOriginalName();
            $data['file_mime_type']     = $file->getMimeType();
            $data['file_size_bytes']    = $file->getSize();
            $data['file_hash']          = hash_file('sha256', $file->getRealPath());
        }

        $dataset->update($data);
        $dataset->countries()->sync($countries);
        $dataset->layers()->sync($layers);

        return redirect()->route('datasets.show', $dataset)
            ->with('success', "Jeu de données « {$dataset->title} » mis à jour.");
    }

    public function destroy(Dataset $dataset)
    {
        $this->authorize('delete', $dataset);

        if ($dataset->file_path) {
            Storage::disk('local')->delete($dataset->file_path);
        }

        $title = $dataset->title;
        $dataset->delete();

        return redirect()->route('datasets.index')
            ->with('success', "Jeu de données « {$title} » supprimé.");
    }

    public function transition(Request $request, Dataset $dataset)
    {
        $this->authorize('transition', $dataset);

        $request->validate([
            'transition' => 'required|string',
            'comment'    => 'nullable|string|max:1000',
        ]);

        try {
            $fromStatus = $dataset->status;
            $newStatus  = WorkflowStatus::from($request->transition);
            $dataset->transitionWorkflowTo($newStatus, $request->comment);

            $this->notifyWorkflowTransition(
                $dataset, 'dataset', $dataset->title,
                $fromStatus, $newStatus->value,
                $request->user(), $request->comment,
            );

            \Illuminate\Support\Facades\Cache::forget('dashboard_kpis');
            \Illuminate\Support\Facades\Cache::forget('sidebar_pending_count');

            return back()->with('success', "Statut mis à jour : {$newStatus->label()}");
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // ── Téléchargement ────────────────────────────────────────────────────────

    public function download(Dataset $dataset)
    {
        $this->authorize('view', $dataset);

        if ($dataset->access_type === 'confidential' && ! auth()->user()->hasAnyRole(['super-admin', 'admin'])) {
            abort(403, 'Accès confidentiel réservé aux administrateurs.');
        }

        if (! $dataset->hasFile()) {
            return back()->with('error', 'Aucun fichier disponible pour ce jeu de données.');
        }

        $dataset->increment('download_count');

        $fileName = $dataset->file_original_name ?? basename($dataset->file_path);
        return Storage::disk('local')->download($dataset->file_path, $fileName);
    }

    // ── Export Excel ─────────────────────────────────────────────────────────

    public function export(Request $request)
    {
        $this->authorize('viewAny', Dataset::class);

        $filters   = $request->only(['status', 'format', 'access_type', 'category_id', 'search']);
        $filename  = 'datasets-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(new DatasetsExport($filters), $filename);
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    private function formData(): array
    {
        return [
            'categories'        => LayerCategory::with('domain')->orderBy('name')->get(),
            'organisations'     => Organisation::active()->orderBy('name')->get(),
            'sensitivityLevels' => SensitivityLevel::orderBy('access_level')->orderBy('name')->get(),
            'countries'         => Country::members()->orderBy('name')->get(),
            'layers'            => SigLayer::where('status', WorkflowStatus::Published->value)
                                       ->orderBy('name')->get(),
            'formats'           => $this->formats(),
            'accessTypes'       => $this->accessTypes(),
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
            'open'         => ['label' => 'Ouvert',       'color' => 'success', 'icon' => 'bi-unlock'],
            'restricted'   => ['label' => 'Restreint',    'color' => 'warning', 'icon' => 'bi-lock'],
            'confidential' => ['label' => 'Confidentiel', 'color' => 'danger',  'icon' => 'bi-shield-lock'],
        ];
    }
}
