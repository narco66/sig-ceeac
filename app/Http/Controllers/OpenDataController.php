<?php

namespace App\Http\Controllers;

use App\Enums\WorkflowStatus;
use App\Models\Dataset;
use App\Models\LayerCategory;
use App\Models\SigLayer;
use Illuminate\Http\Request;

class OpenDataController extends Controller
{
    public function index(Request $request)
    {
        // Datasets ouverts et publiés
        $datasetsQuery = Dataset::where('status', 'published')
            ->where('access_type', 'open')
            ->with(['category', 'owner:id,name', 'countries:id,name,iso2'])
            ->orderByDesc('updated_at');

        if ($request->filled('search')) {
            $s = $request->search;
            $datasetsQuery->where(function ($q) use ($s) {
                $q->where('title', 'ilike', "%{$s}%")
                  ->orWhere('code', 'ilike', "%{$s}%")
                  ->orWhere('description', 'ilike', "%{$s}%");
            });
        }
        if ($request->filled('format')) {
            $datasetsQuery->where('format', $request->format);
        }
        if ($request->filled('category_id')) {
            $datasetsQuery->where('category_id', $request->category_id);
        }

        $datasets = $datasetsQuery->paginate(12)->withQueryString();

        // Couches publiées publiques
        $layersQuery = SigLayer::published()
            ->where('is_public', true)
            ->with(['category'])
            ->orderByDesc('updated_at');

        if ($request->filled('search')) {
            $s = $request->search;
            $layersQuery->where(function ($q) use ($s) {
                $q->where('name', 'ilike', "%{$s}%")
                  ->orWhere('code', 'ilike', "%{$s}%");
            });
        }
        if ($request->filled('category_id')) {
            $layersQuery->where('category_id', $request->category_id);
        }

        $layers = $layersQuery->limit(20)->get();

        // Données de filtre
        $formats = Dataset::where('status', 'published')
            ->where('access_type', 'open')
            ->distinct()
            ->orderBy('format')
            ->pluck('format');

        $categories = LayerCategory::whereHas('datasets', fn($q) => $q->where('status', 'published')->where('access_type', 'open'))
            ->orWhereHas('layers', fn($q) => $q->where('status', 'published')->where('is_public', true))
            ->orderBy('name')
            ->get();

        // Statistiques publiques
        $stats = [
            'datasets_count' => Dataset::where('status', 'published')->where('access_type', 'open')->count(),
            'layers_count'   => SigLayer::published()->where('is_public', true)->count(),
            'formats_count'  => $formats->count(),
        ];

        return view('opendata.index', compact('datasets', 'layers', 'formats', 'categories', 'stats'));
    }

    public function dataset(Dataset $dataset)
    {
        // Seuls les datasets publiés et ouverts sont accessibles publiquement
        if ($dataset->status !== WorkflowStatus::Published->value || $dataset->access_type !== 'open') {
            abort(404);
        }

        $dataset->load(['category.domain', 'owner:id,name', 'countries', 'layers']);
        $dataset->increment('view_count');

        return view('opendata.dataset', compact('dataset'));
    }

    public function layer(SigLayer $layer)
    {
        if ($layer->status !== WorkflowStatus::Published->value || ! $layer->is_public) {
            abort(404);
        }

        $layer->load(['category.domain', 'owner:id,name', 'countries', 'crs']);
        $layer->increment('view_count');

        return view('opendata.layer', compact('layer'));
    }
}
