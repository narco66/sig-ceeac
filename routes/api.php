<?php

use App\Http\Controllers\Api\V1\AdminUnitController;
use App\Http\Controllers\Api\V1\CountryController;
use App\Http\Controllers\Api\V1\DatasetController;
use App\Http\Controllers\Api\V1\DocumentController;
use App\Http\Controllers\Api\V1\LayerController;
use App\Http\Controllers\Api\V1\ProjectController;
use App\Http\Controllers\Api\V1\ServiceController;
use App\Http\Controllers\Api\V1\TokenController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| SIG-CEEAC — API REST V1
| Authentication : Laravel Sanctum (Bearer token)
| Base URL       : /api/v1
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->name('api.v1.')->group(function () {

    // ── Santé ────────────────────────────────────────────────────────────────
    Route::get('/health', function () {
        return response()->json([
            'status'  => 'ok',
            'app'     => config('app.name'),
            'version' => config('sig.version', '1.0.0'),
            'time'    => now()->toIso8601String(),
        ]);
    })->name('health');

    // ── Authentification (token Sanctum) ─────────────────────────────────────
    // Limité à 5 req/min et 20 req/h par IP pour prévenir le brute-force
    Route::middleware('throttle:api.tokens')
        ->post('/tokens', [TokenController::class, 'store'])->name('tokens.store');

    // ── Endpoints publics (pas d'auth requis) ────────────────────────────────
    // Limités à 30 req/min par IP
    Route::middleware('throttle:api.public')->group(function () {
        Route::get('/countries',           [CountryController::class, 'index'])->name('countries.index');
        Route::get('/countries/{country}', [CountryController::class, 'show'])->name('countries.show');

        Route::get('/layers',              [LayerController::class, 'index'])->name('layers.index');
        Route::get('/layers/{layer}',      [LayerController::class, 'show'])->name('layers.show');

        Route::get('/projects',            [ProjectController::class, 'index'])->name('projects.index');
        Route::get('/projects/{project}',  [ProjectController::class, 'show'])->name('projects.show');

        Route::get('/documents',           [DocumentController::class, 'index'])->name('documents.index');
        Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show');
    });

    // ── Endpoints protégés (Sanctum requis) ──────────────────────────────────
    Route::middleware('auth:sanctum')->group(function () {

        // Utilisateur courant
        Route::get('/me', function (Request $request) {
            return response()->json([
                'data' => array_merge(
                    $request->user()->only(['id', 'name', 'email', 'preferred_language', 'is_active']),
                    ['roles'       => $request->user()->getRoleNames(),
                     'permissions' => $request->user()->getAllPermissions()->pluck('name')]
                ),
            ]);
        })->name('me');

        // Gestion des tokens
        Route::get('/tokens',    [TokenController::class, 'index'])->name('tokens.index');
        Route::delete('/tokens', [TokenController::class, 'destroy'])->name('tokens.destroy');

        // Couches SIG (écriture)
        Route::post('/layers',           [LayerController::class, 'store'])->name('layers.store');
        Route::put('/layers/{layer}',    [LayerController::class, 'update'])->name('layers.update');
        Route::patch('/layers/{layer}',  [LayerController::class, 'update'])->name('layers.patch');
        Route::delete('/layers/{layer}', [LayerController::class, 'destroy'])->name('layers.destroy');

        // Datasets (CRUD complet)
        Route::get('/datasets',              [DatasetController::class, 'index'])->name('datasets.index');
        Route::get('/datasets/{dataset}',    [DatasetController::class, 'show'])->name('datasets.show');
        Route::post('/datasets',             [DatasetController::class, 'store'])->name('datasets.store');
        Route::put('/datasets/{dataset}',    [DatasetController::class, 'update'])->name('datasets.update');
        Route::patch('/datasets/{dataset}',  [DatasetController::class, 'update'])->name('datasets.patch');
        Route::delete('/datasets/{dataset}', [DatasetController::class, 'destroy'])->name('datasets.destroy');

        // Unités administratives
        Route::get('/admin-units',               [AdminUnitController::class, 'index'])->name('admin-units.index');
        Route::get('/admin-units/{adminUnit}',   [AdminUnitController::class, 'show'])->name('admin-units.show');

        // Services OGC
        Route::get('/services/wms', [ServiceController::class, 'wmsCapabilities'])->name('services.wms');
        Route::get('/services/wfs', [ServiceController::class, 'wfsCapabilities'])->name('services.wfs');
    });
});
