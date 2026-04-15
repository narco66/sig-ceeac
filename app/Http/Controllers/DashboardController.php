<?php

namespace App\Http\Controllers;

use App\Models\Dataset;
use App\Models\Document;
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

        // ── KPIs (mis en cache 5 min) ─────────────────────────────────────
        $kpis = Cache::remember('dashboard_kpis', $ttl, function () {
            $pendingStatuses = ['submitted', 'under_review'];

            return [
                'layers'   => SigLayer::published()->count(),
                'datasets' => Dataset::where('status', 'published')->count(),
                'docs'     => Document::where('status', 'published')->count(),
                'users'    => User::where('is_active', true)->count(),
                'pending'  => SigLayer::whereIn('status', $pendingStatuses)->count()
                            + Dataset::whereIn('status', $pendingStatuses)->count()
                            + Document::whereIn('status', $pendingStatuses)->count(),
            ];
        });

        // ── Activité récente (8 derniers audits) ──────────────────────────
        $recentQuery = Audit::with('user')
            ->orderByDesc('created_at')
            ->limit(8);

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

        return view('dashboard', compact('kpis', 'recentActivity', 'recentLayers', 'activeProjects'));
    }
}
