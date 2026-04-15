<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\GeoServerService;
use Illuminate\Http\JsonResponse;

class ServiceController extends Controller
{
    public function __construct(private GeoServerService $geoServer) {}

    public function wmsCapabilities(): JsonResponse
    {
        return response()->json([
            'service_type'    => 'WMS',
            'capabilities_url' => $this->geoServer->getWmsCapabilitiesUrl(),
            'workspace'       => config('sig.geoserver.workspace'),
            'layers'          => $this->geoServer->getLayers(),
        ]);
    }

    public function wfsCapabilities(): JsonResponse
    {
        return response()->json([
            'service_type'    => 'WFS',
            'capabilities_url' => $this->geoServer->getWfsCapabilitiesUrl(),
            'workspace'       => config('sig.geoserver.workspace'),
        ]);
    }
}
