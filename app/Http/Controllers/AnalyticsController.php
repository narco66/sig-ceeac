<?php

namespace App\Http\Controllers;

use App\Exports\DatasetsExport;
use App\Exports\DocumentsExport;
use App\Exports\LayersExport;
use App\Exports\ProjectsExport;
use App\Models\Dataset;
use App\Models\Document;
use App\Models\Organisation;
use App\Models\Project;
use App\Models\SigLayer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-analytics');

        $ttl = config('sig.cache.layers_ttl', 3600); // 1h

        $stats = Cache::remember('analytics_stats', $ttl, function () {
            // ── Couches SIG ──────────────────────────────────────────────────
            $layersByStatus = SigLayer::select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status');

            $layersByGeometry = SigLayer::select('geometry_type', DB::raw('count(*) as total'))
                ->whereNotNull('geometry_type')
                ->groupBy('geometry_type')
                ->pluck('total', 'geometry_type');

            $layersByCategory = SigLayer::select('category_id', DB::raw('count(*) as total'))
                ->with('category:id,name')
                ->groupBy('category_id')
                ->get()
                ->mapWithKeys(fn($row) => [($row->category?->name ?? 'Sans catégorie') => $row->total]);

            // ── Datasets ─────────────────────────────────────────────────────
            $datasetsByStatus = Dataset::select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status');

            $datasetsByFormat = Dataset::select('format', DB::raw('count(*) as total'))
                ->whereNotNull('format')
                ->groupBy('format')
                ->orderByDesc('total')
                ->limit(8)
                ->pluck('total', 'format');

            // ── Documents ────────────────────────────────────────────────────
            $documentsByStatus = Document::select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status');

            $documentsByType = Document::select('type', DB::raw('count(*) as total'))
                ->whereNotNull('type')
                ->groupBy('type')
                ->orderByDesc('total')
                ->limit(8)
                ->pluck('total', 'type');

            $topDownloaded = Document::orderByDesc('download_count')
                ->limit(10)
                ->get(['id', 'title', 'type', 'download_count']);

            // ── Projets ──────────────────────────────────────────────────────
            $projectsByStatus = Project::select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status');

            // ── Activité mensuelle (12 derniers mois) ────────────────────────
            $monthlyLayers = SigLayer::select(
                    DB::raw("to_char(created_at, 'YYYY-MM') as month"),
                    DB::raw('count(*) as total')
                )
                ->where('created_at', '>=', now()->subMonths(12))
                ->groupBy('month')
                ->orderBy('month')
                ->pluck('total', 'month');

            $monthlyDatasets = Dataset::select(
                    DB::raw("to_char(created_at, 'YYYY-MM') as month"),
                    DB::raw('count(*) as total')
                )
                ->where('created_at', '>=', now()->subMonths(12))
                ->groupBy('month')
                ->orderBy('month')
                ->pluck('total', 'month');

            $months = collect();
            for ($i = 11; $i >= 0; $i--) {
                $months->push(now()->subMonths($i)->format('Y-m'));
            }

            return compact(
                'layersByStatus', 'layersByGeometry', 'layersByCategory',
                'datasetsByStatus', 'datasetsByFormat',
                'documentsByStatus', 'documentsByType', 'topDownloaded',
                'projectsByStatus',
                'monthlyLayers', 'monthlyDatasets', 'months'
            );
        });

        // KPIs globaux non mis en cache (données temps-réel)
        $kpis = [
            'layers_total'     => SigLayer::count(),
            'layers_published' => SigLayer::where('status', 'published')->count(),
            'datasets_total'   => Dataset::count(),
            'documents_total'  => Document::count(),
            'projects_active'  => Project::where('status', 'active')->count(),
            'organisations'    => Organisation::count(),
        ];

        $months              = $stats['months'];
        $monthLabels         = $months->map(fn($m) => \Carbon\Carbon::createFromFormat('Y-m', $m)->isoFormat('MMM YY'))->values();
        $monthlyLayersData   = $months->map(fn($m) => $stats['monthlyLayers']->get($m, 0))->values();
        $monthlyDatasetsData = $months->map(fn($m) => $stats['monthlyDatasets']->get($m, 0))->values();

        return view('analyses.index', array_merge($stats, compact(
            'kpis',
            'monthLabels', 'monthlyLayersData', 'monthlyDatasetsData'
        )));
    }

    // ── Exports Excel ────────────────────────────────────────────────────────

    public function exportLayers(Request $request)
    {
        $this->authorize('export-data');
        $filters = $request->only(['status', 'category_id']);
        $filename = 'couches-sig-' . now()->format('Ymd-Hi') . '.xlsx';
        return Excel::download(new LayersExport($filters), $filename);
    }

    public function exportDatasets(Request $request)
    {
        $this->authorize('export-data');
        $filters = $request->only(['status', 'format', 'country_id']);
        $filename = 'datasets-' . now()->format('Ymd-Hi') . '.xlsx';
        return Excel::download(new DatasetsExport($filters), $filename);
    }

    public function exportDocuments(Request $request)
    {
        $this->authorize('export-data');
        $filters = $request->only(['status', 'type', 'country_id']);
        $filename = 'documents-' . now()->format('Ymd-Hi') . '.xlsx';
        return Excel::download(new DocumentsExport($filters), $filename);
    }

    public function exportProjects(Request $request)
    {
        $this->authorize('export-data');
        $filters = $request->only(['status', 'is_public']);
        $filename = 'projets-' . now()->format('Ymd-Hi') . '.xlsx';
        return Excel::download(new ProjectsExport($filters), $filename);
    }
}
