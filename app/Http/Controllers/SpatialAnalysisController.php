<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Dataset;
use App\Models\LayerCategory;
use App\Models\SigLayer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SpatialAnalysisController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-analytics');

        $ttl = 900; // 15 min

        // ── Statistiques par pays ─────────────────────────────────────────────
        $coverageByCountry = Cache::remember('spatial_coverage_country', $ttl, function () {
            return DB::table('sig_layers')
                ->join('layer_country', 'sig_layers.id', '=', 'layer_country.sig_layer_id')
                ->join('countries', 'countries.id', '=', 'layer_country.country_id')
                ->where('sig_layers.status', 'published')
                ->whereNull('sig_layers.deleted_at')
                ->select('countries.name', 'countries.iso2', DB::raw('count(sig_layers.id) as layer_count'))
                ->groupBy('countries.id', 'countries.name', 'countries.iso2')
                ->orderByDesc('layer_count')
                ->get();
        });

        // ── Couches sans pays assigné ─────────────────────────────────────────
        $layersNoCoverage = Cache::remember('spatial_layers_no_country', $ttl, function () {
            return SigLayer::published()
                ->whereDoesntHave('countries')
                ->count();
        });

        // ── Distribution par type de géométrie ───────────────────────────────
        $geomDistribution = Cache::remember('spatial_geom_distribution', $ttl, function () {
            return SigLayer::published()
                ->whereNotNull('geometry_type')
                ->select('geometry_type', DB::raw('count(*) as total'))
                ->groupBy('geometry_type')
                ->orderByDesc('total')
                ->get();
        });

        // ── Distribution par SRID ─────────────────────────────────────────────
        $sridDistribution = Cache::remember('spatial_srid_distribution', $ttl, function () {
            return SigLayer::published()
                ->whereNotNull('srid')
                ->select('srid', DB::raw('count(*) as total'))
                ->groupBy('srid')
                ->orderByDesc('total')
                ->limit(10)
                ->get();
        });

        // ── Couverture spatiale (bbox) ────────────────────────────────────────
        $bboxStats = Cache::remember('spatial_bbox_stats', $ttl, function () {
            return SigLayer::published()
                ->whereNotNull('bbox_min_x')
                ->selectRaw('
                    count(*) as layers_with_bbox,
                    min(bbox_min_x) as global_min_x,
                    min(bbox_min_y) as global_min_y,
                    max(bbox_max_x) as global_max_x,
                    max(bbox_max_y) as global_max_y,
                    avg(bbox_max_x - bbox_min_x) as avg_width_deg,
                    avg(bbox_max_y - bbox_min_y) as avg_height_deg
                ')
                ->first();
        });

        // ── Couches par catégorie + statistiques avancées ─────────────────────
        $categoryStats = Cache::remember('spatial_category_stats', $ttl, function () {
            return DB::table('sig_layers')
                ->leftJoin('layer_categories', 'sig_layers.category_id', '=', 'layer_categories.id')
                ->where('sig_layers.status', 'published')
                ->select(
                    DB::raw("coalesce(layer_categories.name, 'Sans catégorie') as category"),
                    DB::raw('count(*) as total'),
                    DB::raw('count(sig_layers.bbox_min_x) as with_bbox'),
                    DB::raw('count(sig_layers.file_path) as with_file'),
                    DB::raw('count(sig_layers.geoserver_layer) as on_geoserver')
                )
                ->groupBy('layer_categories.name')
                ->orderByDesc('total')
                ->get();
        });

        // ── Datasets : distribution par format ────────────────────────────────
        $datasetFormatStats = Cache::remember('spatial_dataset_format', $ttl, function () {
            return Dataset::where('status', 'published')
                ->whereNotNull('bbox_min_x')
                ->select('format', DB::raw('count(*) as total'))
                ->groupBy('format')
                ->orderByDesc('total')
                ->get();
        });

        // ── KPIs ──────────────────────────────────────────────────────────────
        $kpis = [
            'total_published'   => SigLayer::published()->count(),
            'with_bbox'         => SigLayer::published()->whereNotNull('bbox_min_x')->count(),
            'with_file'         => SigLayer::published()->whereNotNull('file_path')->count(),
            'on_geoserver'      => SigLayer::published()->where('on_geoserver', true)->count(),
            'countries_covered' => $coverageByCountry->count(),
            'no_country'        => $layersNoCoverage,
        ];

        // ── Couches BBox pour visualisation ──────────────────────────────────
        $layersForMap = SigLayer::published()
            ->whereNotNull('bbox_min_x')
            ->select('id', 'name', 'code', 'geometry_type', 'bbox_min_x', 'bbox_min_y', 'bbox_max_x', 'bbox_max_y')
            ->with('category:id,name')
            ->limit(200)
            ->get();

        $countries = Country::members()->orderBy('name')->get(['id', 'name', 'iso2']);

        return view('spatial.index', compact(
            'kpis', 'coverageByCountry', 'geomDistribution', 'sridDistribution',
            'bboxStats', 'categoryStats', 'datasetFormatStats', 'layersForMap', 'countries'
        ));
    }

    public function coverageByCountry(Request $request)
    {
        $this->authorize('view-analytics');

        $countryId = $request->integer('country_id');

        if (! $countryId) {
            return response()->json(['error' => 'country_id requis'], 422);
        }

        $layers = SigLayer::published()
            ->whereHas('countries', fn($q) => $q->where('countries.id', $countryId))
            ->with('category:id,name')
            ->select('id', 'name', 'code', 'geometry_type', 'category_id', 'bbox_min_x', 'bbox_min_y', 'bbox_max_x', 'bbox_max_y')
            ->orderBy('name')
            ->get()
            ->map(fn($l) => [
                'id'            => $l->id,
                'name'          => $l->name,
                'code'          => $l->code,
                'geometry_type' => $l->geometry_type,
                'category'      => $l->category?->name,
                'bbox'          => $l->bbox_min_x !== null ? [
                    $l->bbox_min_x, $l->bbox_min_y, $l->bbox_max_x, $l->bbox_max_y,
                ] : null,
                'url'           => route('layers.show', $l->id),
            ]);

        return response()->json(['data' => $layers]);
    }
}
