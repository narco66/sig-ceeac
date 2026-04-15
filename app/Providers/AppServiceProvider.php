<?php

namespace App\Providers;

use App\Models\Dataset;
use App\Models\Document;
use App\Models\Project;
use App\Models\SigLayer;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Use Bootstrap pagination
        Paginator::useBootstrapFive();

        // Force HTTPS in production
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Rate limiter général API (60 req/min par user ou IP)
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(
                (int) config('app.api_rate_limit', 60)
            )->by($request->user()?->id ?: $request->ip());
        });

        // Rate limiter strict pour la création de tokens (anti brute-force)
        RateLimiter::for('api.tokens', function (Request $request) {
            return [
                Limit::perMinute(5)->by($request->ip()),
                Limit::perHour(20)->by($request->ip()),
            ];
        });

        // Rate limiter pour les endpoints publics (lecture seule)
        RateLimiter::for('api.public', function (Request $request) {
            return Limit::perMinute(30)->by($request->ip());
        });

        // Invalider le cache analytics quand les données changent
        $bust = fn() => Cache::forget('analytics_stats') && Cache::forget('rapport_synthese');
        foreach ([SigLayer::class, Dataset::class, Document::class, Project::class] as $model) {
            $model::saved($bust);
            $model::deleted($bust);
        }

        // Password reset notification locale
        ResetPassword::createUrlUsing(function ($user, string $token) {
            return url("/reinitialiser-mot-de-passe/{$token}?email={$user->email}");
        });
    }
}
