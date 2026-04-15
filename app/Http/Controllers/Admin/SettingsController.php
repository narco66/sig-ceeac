<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoordinateReferenceSystem;
use App\Models\LayerCategory;
use App\Models\SensitivityLevel;
use App\Models\ThematicDomain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class SettingsController extends Controller
{
    public function index()
    {
        $this->authorize('manage-settings');

        $config = [
            'app'      => [
                'name'    => config('app.name'),
                'env'     => config('app.env'),
                'debug'   => config('app.debug'),
                'locale'  => config('app.locale'),
                'timezone'=> config('app.timezone'),
            ],
            'database' => [
                'driver'  => config('database.default'),
                'host'    => config('database.connections.' . config('database.default') . '.host'),
                'port'    => config('database.connections.' . config('database.default') . '.port'),
                'database'=> config('database.connections.' . config('database.default') . '.database'),
            ],
            'cache'    => [
                'driver'  => config('cache.default'),
            ],
            'geoserver'=> config('sig.geoserver'),
            'sig'      => [
                'countries' => count(config('sig.pays_membres', [])),
                'default_crs'=> config('sig.spatial.default_crs', 'EPSG:4326'),
                'pagination' => config('sig.pagination.default', 25),
            ],
        ];

        $stats = [
            'thematic_domains' => ThematicDomain::count(),
            'layer_categories' => LayerCategory::count(),
            'crs_systems'      => CoordinateReferenceSystem::count(),
            'sensitivity_levels'=> SensitivityLevel::count(),
        ];

        $sensitivityLevels = SensitivityLevel::orderBy('access_level')->get();
        $crsDefault = CoordinateReferenceSystem::where('is_default', true)->first();
        $phpVersion = PHP_VERSION;
        $laravelVersion = app()->version();

        return view('admin.settings.index', compact(
            'config', 'stats', 'sensitivityLevels',
            'crsDefault', 'phpVersion', 'laravelVersion'
        ));
    }

    public function clearCache(Request $request)
    {
        $this->authorize('manage-settings');

        Cache::flush();
        Artisan::call('view:clear');
        Artisan::call('config:clear');
        Artisan::call('route:clear');

        return back()->with('success', 'Cache vidé avec succès (cache, vues, config, routes).');
    }
}
