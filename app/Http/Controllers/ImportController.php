<?php

namespace App\Http\Controllers;

use App\Enums\ImportStatus;
use App\Http\Requests\ImportRequest;
use App\Jobs\ProcessImportJob;
use App\Models\ImportJob;
use App\Models\SigLayer;
use App\Services\ImportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImportController extends Controller
{
    public function __construct(private ImportService $importService) {}

    // ── Liste des jobs ────────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $this->authorize('viewAny', ImportJob::class);

        $query = ImportJob::with(['user:id,name', 'layer:id,name,code'])
            ->orderByDesc('created_at');

        // Les non-admins ne voient que leurs propres jobs
        if (! $request->user()->hasPermissionTo('manage-imports')) {
            $query->forUser($request->user()->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('format')) {
            $query->where('source_format', $request->format);
        }

        $jobs     = $query->paginate(20)->withQueryString();
        $statuses = ImportStatus::cases();
        $formats  = ['geojson', 'csv', 'shapefile', 'gpkg', 'kml'];

        return view('imports.index', compact('jobs', 'statuses', 'formats'));
    }

    // ── Formulaire de création ────────────────────────────────────────────────

    public function create()
    {
        $this->authorize('create', ImportJob::class);

        $layers  = SigLayer::orderBy('name')->get(['id', 'name', 'code']);
        $formats = [
            'geojson'   => ['label' => 'GeoJSON', 'icon' => 'bi-filetype-json', 'ext' => '.geojson, .json'],
            'csv'       => ['label' => 'CSV (coordonnées)', 'icon' => 'bi-filetype-csv', 'ext' => '.csv'],
            'shapefile' => ['label' => 'Shapefile (ZIP)', 'icon' => 'bi-file-zip', 'ext' => '.zip'],
            'gpkg'      => ['label' => 'GeoPackage', 'icon' => 'bi-box', 'ext' => '.gpkg'],
            'kml'       => ['label' => 'KML / KMZ', 'icon' => 'bi-geo-alt', 'ext' => '.kml, .kmz'],
        ];

        return view('imports.create', compact('layers', 'formats'));
    }

    // ── Création du job ───────────────────────────────────────────────────────

    public function store(ImportRequest $request)
    {
        $this->authorize('create', ImportJob::class);

        $file   = $request->file('source_file');
        $format = $request->source_format;

        // Validation rapide du fichier avant de créer le job
        $tmpPath = $file->getRealPath();
        $errors  = $this->importService->validateFile($tmpPath, $format);

        if (! empty($errors)) {
            return back()
                ->withInput()
                ->withErrors(['source_file' => $errors]);
        }

        // Stocker le fichier
        $path = $file->store("import_files/{$request->user()->id}", 'local');

        $job = ImportJob::create([
            'user_id'         => $request->user()->id,
            'sig_layer_id'    => $request->sig_layer_id,
            'name'            => $request->name,
            'source_format'   => $format,
            'source_file_path'=> $path,
            'source_file_name'=> $file->getClientOriginalName(),
            'source_file_size'=> $file->getSize(),
            'target_table'    => $request->target_table,
            'geometry_type'   => $request->geometry_type,
            'srid'            => $request->integer('srid', 4326),
            'csv_delimiter'   => $request->csv_delimiter ?: ',',
            'csv_lon_column'  => $request->csv_lon_column,
            'csv_lat_column'  => $request->csv_lat_column,
            'csv_encoding'    => $request->csv_encoding ?: 'UTF-8',
            'status'          => ImportStatus::Pending,
        ]);

        // Dispatcher le job en queue (ou synchrone si QUEUE_CONNECTION=sync)
        ProcessImportJob::dispatch($job);

        return redirect()->route('imports.show', $job)
            ->with('success', "Import « {$job->name} » lancé avec succès.");
    }

    // ── Détail du job ─────────────────────────────────────────────────────────

    public function show(ImportJob $import)
    {
        $this->authorize('view', $import);

        $import->load(['user:id,name', 'layer:id,name,code']);

        return view('imports.show', ['job' => $import]);
    }

    // ── Annulation ────────────────────────────────────────────────────────────

    public function cancel(ImportJob $import)
    {
        $this->authorize('cancel', $import);

        $import->update([
            'status'       => ImportStatus::Cancelled,
            'completed_at' => now(),
        ]);

        return back()->with('success', "Import « {$import->name} » annulé.");
    }

    // ── Suppression ───────────────────────────────────────────────────────────

    public function destroy(ImportJob $import)
    {
        $this->authorize('delete', $import);

        if ($import->source_file_path) {
            Storage::disk('local')->delete($import->source_file_path);
        }

        $name = $import->name;
        $import->delete();

        return redirect()->route('imports.index')
            ->with('success', "Import « {$name} » supprimé.");
    }

    // ── Statut JSON (polling AJAX) ────────────────────────────────────────────

    public function status(ImportJob $import)
    {
        $this->authorize('view', $import);

        return response()->json([
            'status'            => $import->status->value,
            'status_label'      => $import->status->label(),
            'status_color'      => $import->status->color(),
            'progress_pct'      => $import->progress_pct,
            'imported_features' => $import->imported_features,
            'total_features'    => $import->total_features,
            'failed_features'   => $import->failed_features,
            'is_terminal'       => $import->status->isTerminal(),
            'duration'          => $import->duration,
        ]);
    }
}
