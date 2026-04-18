<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Dataset;
use App\Models\Document;
use App\Models\ImportJob;
use App\Models\Project;
use App\Models\SigLayer;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use OwenIt\Auditing\Models\Audit;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $ttl  = config('sig.cache.dashboard_kpi_ttl', 300);
        $user = auth()->user();

        // ── KPIs globaux (mis en cache 5 min) ────────────────────────────
        $kpis = Cache::remember('dashboard_kpis', $ttl, function () {
            $pending = ['submitted', 'under_review'];
            return [
                'layers'   => SigLayer::published()->count(),
                'datasets' => Dataset::where('status', 'published')->count(),
                'docs'     => Document::where('status', 'published')->count(),
                'users'    => User::where('is_active', true)->count(),
                'pending'  => SigLayer::whereIn('status', $pending)->count()
                            + Dataset::whereIn('status', $pending)->count()
                            + Document::whereIn('status', $pending)->count(),
            ];
        });

        // ── File de travail : ce qui ATTEND l'action de l'utilisateur ─────
        $workQueue = $this->buildWorkQueue($user);

        // ── Activité récente (8 derniers audits) ──────────────────────────
        $recentQuery = Audit::with('user')->orderByDesc('created_at')->limit(8);
        if (! $user->hasAnyRole(['super-admin', 'admin'])) {
            $recentQuery->where('user_id', $user->id);
        }
        $recentActivity = $recentQuery->get();

        // ── Couches publiées récemment ────────────────────────────────────
        $recentLayers = SigLayer::with('category')
            ->published()
            ->orderByDesc('updated_at')
            ->limit(5)
            ->get();

        // ── Projets actifs ────────────────────────────────────────────────
        $activeProjects = Project::where('status', 'active')
            ->orderByDesc('updated_at')
            ->limit(5)
            ->get();

        // ── Pays membres CEEAC (petite table stable, pas de cache objet) ─
        $memberCountries = Country::members()
            ->orderBy('name')
            ->get(['id', 'name', 'iso2', 'iso3', 'capital']);

        return view('dashboard', compact(
            'kpis', 'workQueue', 'recentActivity', 'recentLayers', 'activeProjects',
            'memberCountries'
        ));
    }

    // ─────────────────────────────────────────────────────────────────────────

    private function buildWorkQueue($user): array
    {
        $isValidator = $user->hasAnyPermission([
            'validate-layers', 'validate-datasets', 'validate-documents',
            'review-layers',   'review-datasets',   'review-documents',
        ]);
        $isAdmin = $user->hasAnyRole(['super-admin', 'admin']);
        $canImport = $user->hasAnyPermission(['import-data', 'manage-imports']);

        $queue = [];

        // ── Pour les validateurs / admins : items soumis en attente ───────
        if ($isValidator || $isAdmin) {
            $pendingLayers = SigLayer::whereIn('status', ['submitted', 'under_review'])
                ->with('category:id,name')
                ->orderBy('updated_at')
                ->limit(8)
                ->get();

            $pendingDatasets = Dataset::whereIn('status', ['submitted', 'under_review'])
                ->orderBy('updated_at')
                ->limit(5)
                ->get();

            $pendingDocs = Document::whereIn('status', ['submitted', 'under_review'])
                ->orderBy('updated_at')
                ->limit(5)
                ->get();

            $queue['to_validate'] = [
                'layers'   => $pendingLayers,
                'datasets' => $pendingDatasets,
                'docs'     => $pendingDocs,
                'total'    => $pendingLayers->count() + $pendingDatasets->count() + $pendingDocs->count(),
            ];
        }

        // ── Pour tout utilisateur : mes propres soumissions en cours ──────
        $mySubmissions = collect();

        foreach (['submitted', 'under_review', 'validated', 'rejected'] as $st) {
            $layers = SigLayer::where('status', $st)
                ->where('owner_id', $user->id)
                ->select('id', 'name', 'status', 'updated_at')
                ->limit(4)
                ->get()
                ->map(fn($l) => ['type' => 'layer', 'title' => $l->name, 'status' => $l->status, 'url' => route('layers.show', $l->id), 'date' => $l->updated_at]);

            $datasets = Dataset::where('status', $st)
                ->where('owner_id', $user->id)
                ->select('id', 'title', 'status', 'updated_at')
                ->limit(4)
                ->get()
                ->map(fn($d) => ['type' => 'dataset', 'title' => $d->title, 'status' => $d->status, 'url' => route('datasets.show', $d->id), 'date' => $d->updated_at]);

            $mySubmissions = $mySubmissions->merge($layers)->merge($datasets);
        }

        $mySubmissions = $mySubmissions->sortByDesc('date')->take(8);

        if ($mySubmissions->isNotEmpty()) {
            $queue['my_submissions'] = $mySubmissions;
        }

        // ── Imports récents (pour les utilisateurs ayant accès) ───────────
        if ($canImport) {
            $recentImports = ImportJob::where('user_id', $user->id)
                ->orderByDesc('created_at')
                ->limit(5)
                ->get();

            if ($recentImports->isNotEmpty()) {
                $queue['imports'] = $recentImports;
            }
        }

        // ── Notifications non lues ────────────────────────────────────────
        $unread = $user->unreadNotifications()->limit(4)->get();
        if ($unread->isNotEmpty()) {
            $queue['notifications'] = $unread;
        }

        return $queue;
    }
}
