<?php

namespace App\Http\Controllers;

use App\Models\OgcService;
use App\Models\SigLayer;
use App\Services\GeoServerService;
use Illuminate\Support\Facades\Cache;

class ServicesController extends Controller
{
    public function __construct(private GeoServerService $geoserver) {}

    public function index()
    {
        // Services WMS publiés
        $wmsServices = OgcService::with(['layer.category', 'workspace'])
            ->where('service_type', 'WMS')
            ->where('is_active', true)
            ->orderBy('layer_name')
            ->get();

        // Services WFS publiés
        $wfsServices = OgcService::with(['layer', 'workspace'])
            ->where('service_type', 'WFS')
            ->where('is_active', true)
            ->orderBy('layer_name')
            ->get();

        // Statut GeoServer (mis en cache 2 min)
        $geoStatus = Cache::remember('geoserver_status_services', 120, function () {
            return $this->geoserver->ping();
        });

        $config = config('sig.geoserver');

        $wmsCapabilitiesUrl = rtrim($config['url'] ?? '', '/')
            . '/ows?service=WMS&version=1.3.0&request=GetCapabilities';
        $wfsCapabilitiesUrl = rtrim($config['url'] ?? '', '/')
            . '/ows?service=WFS&version=2.0.0&request=GetCapabilities';
        $wcsCapabilitiesUrl = rtrim($config['url'] ?? '', '/')
            . '/ows?service=WCS&version=2.0.1&request=GetCapabilities';

        $kpis = [
            'wms_count'       => $wmsServices->count(),
            'wfs_count'       => $wfsServices->count(),
            'published_layers' => SigLayer::where('status', 'published')->count(),
        ];

        return view('services.index', compact(
            'wmsServices', 'wfsServices',
            'geoStatus', 'config',
            'wmsCapabilitiesUrl', 'wfsCapabilitiesUrl', 'wcsCapabilitiesUrl',
            'kpis'
        ));
    }
}
