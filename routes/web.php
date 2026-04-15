<?php

use App\Http\Controllers\Admin\AuditController;
use App\Http\Controllers\Admin\GeoServerController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\ApiDocsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\DatasetController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\OrganisationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\Referentiel\AdministrativeUnitController;
use App\Http\Controllers\Referentiel\CountryController;
use App\Http\Controllers\Referentiel\CrsController;
use App\Http\Controllers\Referentiel\LayerCategoryController;
use App\Http\Controllers\Referentiel\ThematicDomainController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\SigLayerController;
use Illuminate\Support\Facades\Route;

// ── Landing / home ──────────────────────────────────────────────────────────
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
})->name('home');

// ── Dashboard ────────────────────────────────────────────────────────────────
Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// ── Profile ──────────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ── Organisations ────────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('organisations', OrganisationController::class);
});

// ── Couches SIG ──────────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('layers', SigLayerController::class);
    Route::post('/layers/{layer}/transition', [SigLayerController::class, 'transition'])
        ->name('layers.transition');
});

// ── Datasets ─────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('datasets', DatasetController::class);
    Route::post('/datasets/{dataset}/transition', [DatasetController::class, 'transition'])
        ->name('datasets.transition');
});

// ── Documents ─────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('documents', DocumentController::class);
    Route::post('/documents/{document}/transition', [DocumentController::class, 'transition'])
        ->name('documents.transition');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])
        ->name('documents.download');
});

// ── Projets ───────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('projects', ProjectController::class);
});

// ── Carte interactive ─────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/cartes', [MapController::class, 'show'])->name('cartes.show');
});

// ── API documentation & tokens ────────────────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/api/docs', [ApiDocsController::class, 'index'])->name('api.docs');
    Route::post('/api/tokens', [ApiDocsController::class, 'createToken'])->name('api.tokens.create');
    Route::delete('/api/tokens/{token}', [ApiDocsController::class, 'revokeToken'])->name('api.tokens.revoke');
});

// ── Référentiels ──────────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified'])
    ->prefix('referentiels')
    ->name('referentiels.')
    ->group(function () {
        // Pays membres
        Route::get('/pays',          [CountryController::class, 'index'])->name('pays.index');
        Route::get('/pays/{country}', [CountryController::class, 'show'])->name('pays.show');

        // Unités administratives
        Route::get('/unites',       [AdministrativeUnitController::class, 'index'])->name('unites.index');
        Route::get('/unites/{unit}', [AdministrativeUnitController::class, 'show'])->name('unites.show');

        // Organisations → redirige vers le module principal
        Route::redirect('/organisations', '/organisations');

        // Domaines thématiques (CRUD admin via manage-settings)
        Route::resource('thematiques', ThematicDomainController::class)
            ->parameter('thematiques', 'thematique');

        // Catégories de couches
        Route::resource('categories', LayerCategoryController::class)
            ->parameter('categories', 'category');

        // Systèmes de coordonnées (projections)
        Route::resource('projections', CrsController::class)
            ->parameter('projections', 'projection');
    });

// ── Administration ────────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Utilisateurs
        Route::resource('users', AdminUserController::class);
        Route::patch('/users/{user}/toggle', [AdminUserController::class, 'toggleActive'])
            ->name('users.toggle');

        // Rôles & permissions
        Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
        Route::get('/roles/{role}', [RoleController::class, 'show'])->name('roles.show');
        Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');

        // Journal d'audit
        Route::get('/audit', [AuditController::class, 'index'])->name('audit.index');

        // GeoServer
        Route::get('/geoserver', [GeoServerController::class, 'index'])->name('geoserver.index');
        Route::post('/geoserver/publish-all', [GeoServerController::class, 'publishAll'])->name('geoserver.publish-all');
        Route::post('/geoserver/{layer}/publish', [GeoServerController::class, 'publish'])->name('geoserver.publish');
        Route::post('/geoserver/{layer}/sync', [GeoServerController::class, 'sync'])->name('geoserver.sync');
        Route::delete('/geoserver/{layer}/unpublish', [GeoServerController::class, 'unpublish'])->name('geoserver.unpublish');

        // Paramètres système
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings/clear-cache', [SettingsController::class, 'clearCache'])->name('settings.clear-cache');
    });

// ── Services OGC ─────────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/services', [ServicesController::class, 'index'])->name('services.index');
});

// ── Analyses & Statistiques ───────────────────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/analyses', [AnalyticsController::class, 'index'])->name('analyses.index');
    Route::get('/analyses/export/layers',    [AnalyticsController::class, 'exportLayers'])->name('analyses.export.layers');
    Route::get('/analyses/export/datasets',  [AnalyticsController::class, 'exportDatasets'])->name('analyses.export.datasets');
    Route::get('/analyses/export/documents', [AnalyticsController::class, 'exportDocuments'])->name('analyses.export.documents');
    Route::get('/analyses/export/projects',  [AnalyticsController::class, 'exportProjects'])->name('analyses.export.projects');
});

// ── Rapports PDF ──────────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/rapports',          [RapportController::class, 'index'])->name('rapports.index');
    Route::get('/rapports/synthese', [RapportController::class, 'synthese'])->name('rapports.synthese');
    Route::get('/rapports/layers',   [RapportController::class, 'layersPdf'])->name('rapports.layers');
    Route::get('/rapports/datasets', [RapportController::class, 'datasetsPdf'])->name('rapports.datasets');
});

// ── Auth routes (Breeze) ────────────────────────────────────────────────────
require __DIR__.'/auth.php';
