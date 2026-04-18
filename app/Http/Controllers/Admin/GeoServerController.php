<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SigLayer;
use App\Services\GeoServerService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class GeoServerController extends Controller implements HasMiddleware
{
    public function __construct(private GeoServerService $geoserver)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware(fn($request, $next) =>
                $request->user()->hasPermissionTo('manage-geoserver')
                    ? $next($request)
                    : abort(403, 'Acces non autorise.')
            ),
        ];
    }

    public function index()
    {
        $available = $this->geoserver->isAvailable();
        $version = $available ? $this->geoserver->getVersion() : null;

        $geoLayers = collect($this->geoserver->getLayers())
            ->pluck('name')
            ->toArray();

        $layers = SigLayer::with(['category', 'ogcServices' => fn($q) => $q->where('service_type', 'WMS')])
            ->whereNotNull('geoserver_layer')
            ->orderBy('name')
            ->get()
            ->map(function (SigLayer $layer) use ($geoLayers) {
                $workspace = $layer->geoserver_workspace ?? config('sig.geoserver.workspace');
                $name = $layer->geoserver_layer;
                $layer->is_on_geoserver =
                    (bool) $layer->on_geoserver
                    || (bool) optional($layer->ogcServices->first())->is_active
                    || in_array("{$workspace}:{$name}", $geoLayers, true)
                    || in_array($name, $geoLayers, true);

                return $layer;
            });

        $wmsUrl = $this->geoserver->getWmsCapabilitiesUrl();
        $wfsUrl = $this->geoserver->getWfsCapabilitiesUrl();

        return view('admin.geoserver.index', compact(
            'available',
            'version',
            'layers',
            'wmsUrl',
            'wfsUrl'
        ));
    }

    public function publish(SigLayer $layer)
    {
        $result = $this->geoserver->publishLayer($layer);

        return redirect()
            ->route('admin.geoserver.index')
            ->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    public function unpublish(SigLayer $layer)
    {
        $result = $this->geoserver->unpublishLayer($layer);

        return redirect()
            ->route('admin.geoserver.index')
            ->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    public function sync(SigLayer $layer)
    {
        $result = $this->geoserver->syncLayerMetadata($layer);

        return redirect()
            ->route('admin.geoserver.index')
            ->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    public function publishAll(Request $request)
    {
        $layers = SigLayer::published()->whereNotNull('geoserver_layer')->get();
        $ok = 0;
        $fail = 0;
        $failures = [];

        foreach ($layers as $layer) {
            $result = $this->geoserver->publishLayer($layer);
            if ($result['success']) {
                $ok++;
                continue;
            }

            $fail++;
            $failures[] = [
                'layer' => $layer->name,
                'message' => $result['message'] ?? 'Echec inconnu.',
            ];
        }

        $message = "{$ok} couche(s) publiee(s) avec succes.";

        if ($fail) {
            $message .= " {$fail} echec(s).";
        }

        return redirect()
            ->route('admin.geoserver.index')
            ->with($fail === 0 ? 'success' : 'warning', $message)
            ->with('geoserver_publish_failures', $failures);
    }
}
