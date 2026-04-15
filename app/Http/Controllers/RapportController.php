<?php

namespace App\Http\Controllers;

use App\Models\Dataset;
use App\Models\Document;
use App\Models\Project;
use App\Models\SigLayer;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RapportController extends Controller
{
    public function index()
    {
        $this->authorize('view-analytics');
        return view('rapports.index');
    }

    public function layersPdf(Request $request)
    {
        $this->authorize('export-data');

        $layers = SigLayer::with(['category', 'organisation', 'crs'])
            ->when($request->status, fn($q, $v) => $q->where('status', $v))
            ->when($request->category_id, fn($q, $v) => $q->where('category_id', $v))
            ->orderBy('name')
            ->get();

        $stats = [
            'total'     => $layers->count(),
            'published' => $layers->where('status', 'published')->count(),
            'draft'     => $layers->where('status', 'draft')->count(),
            'public'    => $layers->where('is_public', true)->count(),
        ];

        try {
            $pdf = Pdf::loadView('pdf.layers', compact('layers', 'stats'))
                ->setPaper('a4', 'landscape')
                ->setOptions(['defaultFont' => 'DejaVu Sans', 'isHtml5ParserEnabled' => true]);

            $filename = 'rapport-couches-' . now()->format('Ymd-Hi') . '.pdf';
            return $pdf->download($filename);
        } catch (\Throwable $e) {
            Log::error('PDF layers generation failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'La génération du PDF a échoué. Veuillez réessayer.');
        }
    }

    public function datasetsPdf(Request $request)
    {
        $this->authorize('export-data');

        $datasets = Dataset::with(['organisation', 'thematicDomain', 'country'])
            ->when($request->status, fn($q, $v) => $q->where('status', $v))
            ->orderBy('title')
            ->get();

        $stats = [
            'total'     => $datasets->count(),
            'published' => $datasets->where('status', 'published')->count(),
            'open'      => $datasets->where('access_type', 'open')->count(),
        ];

        try {
            $pdf = Pdf::loadView('pdf.datasets', compact('datasets', 'stats'))
                ->setPaper('a4', 'landscape')
                ->setOptions(['defaultFont' => 'DejaVu Sans', 'isHtml5ParserEnabled' => true]);

            $filename = 'rapport-datasets-' . now()->format('Ymd-Hi') . '.pdf';
            return $pdf->download($filename);
        } catch (\Throwable $e) {
            Log::error('PDF datasets generation failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'La génération du PDF a échoué. Veuillez réessayer.');
        }
    }

    public function synthese(Request $request)
    {
        $this->authorize('export-data');

        $ttl = config('sig.cache.layers_ttl', 3600); // 1h

        $data = Cache::remember('rapport_synthese', $ttl, function () {
            return [
                'layers' => [
                    'total'     => SigLayer::count(),
                    'published' => SigLayer::where('status', 'published')->count(),
                    'public'    => SigLayer::where('is_public', true)->count(),
                    'by_status' => SigLayer::select('status', DB::raw('count(*) as total'))
                        ->groupBy('status')->pluck('total', 'status'),
                    'by_geometry' => SigLayer::select('geometry_type', DB::raw('count(*) as total'))
                        ->whereNotNull('geometry_type')->groupBy('geometry_type')->pluck('total', 'geometry_type'),
                ],
                'datasets' => [
                    'total'     => Dataset::count(),
                    'published' => Dataset::where('status', 'published')->count(),
                    'by_status' => Dataset::select('status', DB::raw('count(*) as total'))
                        ->groupBy('status')->pluck('total', 'status'),
                ],
                'documents' => [
                    'total'      => Document::count(),
                    'published'  => Document::where('status', 'published')->count(),
                    'downloads'  => Document::sum('download_count'),
                    'by_type'    => Document::select('type', DB::raw('count(*) as total'))
                        ->whereNotNull('type')->groupBy('type')->pluck('total', 'type'),
                ],
                'projects' => [
                    'total'  => Project::count(),
                    'active' => Project::where('status', 'active')->count(),
                ],
            ];
        });

        $data['generated_at'] = now();

        try {
            $pdf = Pdf::loadView('pdf.synthese', compact('data'))
                ->setPaper('a4', 'portrait')
                ->setOptions(['defaultFont' => 'DejaVu Sans', 'isHtml5ParserEnabled' => true]);

            $filename = 'synthese-sig-ceeac-' . now()->format('Ymd-Hi') . '.pdf';
            return $pdf->download($filename);
        } catch (\Throwable $e) {
            Log::error('PDF synthese generation failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'La génération du PDF a échoué. Veuillez réessayer.');
        }
    }
}
