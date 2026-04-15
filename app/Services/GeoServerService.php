<?php

namespace App\Services;

use App\Models\OgcService;
use App\Models\SigLayer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeoServerService
{
    private string $baseUrl;
    private string $user;
    private string $password;
    private string $workspace;
    private string $datastore;

    public function __construct()
    {
        $this->baseUrl   = rtrim(config('sig.geoserver.url', ''), '/');
        $this->user      = config('sig.geoserver.user', 'admin');
        $this->password  = config('sig.geoserver.password') ?? '';
        $this->workspace = config('sig.geoserver.workspace', 'sig_ceeac');
        $this->datastore = config('sig.geoserver.datastore', 'sig_ceeac_ds');
    }

    // ── REST helpers ─────────────────────────────────────────────────────────

    private function http()
    {
        $client = Http::withBasicAuth($this->user, $this->password)
                      ->timeout(config('sig.geoserver.timeout', 30))
                      ->retry(2, 200, throw: false)
                      ->acceptJson();

        if (! config('sig.geoserver.verify_ssl', true)) {
            $client = $client->withoutVerifying();
        }

        return $client;
    }

    private function restUrl(string $path): string
    {
        return "{$this->baseUrl}/rest/{$path}";
    }

    // ── Health ───────────────────────────────────────────────────────────────

    public function isAvailable(): bool
    {
        try {
            return $this->http()
                ->get($this->restUrl('about/version'))
                ->successful();
        } catch (\Throwable) {
            return false;
        }
    }

    public function getVersion(): ?string
    {
        try {
            $response = $this->http()->get($this->restUrl('about/version'));
            if ($response->successful()) {
                return data_get($response->json(), 'about.resource.0.Version');
            }
        } catch (\Throwable) {}
        return null;
    }

    public function ping(): array
    {
        $available = $this->isAvailable();

        return [
            'ok' => $available,
            'available' => $available,
            'version' => $available ? $this->getVersion() : null,
            'base_url' => $this->baseUrl,
            'workspace' => $this->workspace,
            'datastore' => $this->datastore,
            'checked_at' => now(),
        ];
    }

    // ── Workspaces ───────────────────────────────────────────────────────────

    public function getWorkspaces(): array
    {
        try {
            $response = $this->http()->get($this->restUrl('workspaces'));
            return $response->successful()
                ? ($response->json()['workspaces']['workspace'] ?? [])
                : [];
        } catch (\Throwable $e) {
            Log::error('GeoServer getWorkspaces failed', ['error' => $e->getMessage()]);
            return [];
        }
    }

    public function workspaceExists(string $name): bool
    {
        try {
            return $this->http()
                ->get($this->restUrl("workspaces/{$name}"))
                ->successful();
        } catch (\Throwable) {
            return false;
        }
    }

    public function createWorkspace(string $name): bool
    {
        try {
            $response = $this->http()->post($this->restUrl('workspaces'), [
                'workspace' => ['name' => $name],
            ]);
            return $response->status() === 201;
        } catch (\Throwable $e) {
            Log::error('GeoServer createWorkspace failed', ['name' => $name, 'error' => $e->getMessage()]);
            return false;
        }
    }

    // ── DataStores (PostGIS) ─────────────────────────────────────────────────

    public function datastoreExists(?string $workspace = null, ?string $store = null): bool
    {
        $ws = $workspace ?? $this->workspace;
        $ds = $store ?? $this->datastore;
        try {
            return $this->http()
                ->get($this->restUrl("workspaces/{$ws}/datastores/{$ds}"))
                ->successful();
        } catch (\Throwable) {
            return false;
        }
    }

    public function createPostGISDatastore(?string $workspace = null, ?string $store = null): bool
    {
        $ws = $workspace ?? $this->workspace;
        $ds = $store ?? $this->datastore;

        $payload = [
            'dataStore' => [
                'name'    => $ds,
                'type'    => 'PostGIS',
                'enabled' => true,
                'connectionParameters' => [
                    'entry' => [
                        ['@key' => 'dbtype',   '$' => 'postgis'],
                        ['@key' => 'host',     '$' => config('database.connections.pgsql.host', '127.0.0.1')],
                        ['@key' => 'port',     '$' => (string) config('database.connections.pgsql.port', '5432')],
                        ['@key' => 'database', '$' => config('database.connections.pgsql.database', 'sig_ceeac')],
                        ['@key' => 'user',     '$' => config('database.connections.pgsql.username', 'postgres')],
                        ['@key' => 'passwd',   '$' => config('database.connections.pgsql.password', '')],
                        ['@key' => 'schema',   '$' => 'public'],
                        ['@key' => 'Expose primary keys', '$' => 'true'],
                        ['@key' => 'fetch size', '$' => '1000'],
                        ['@key' => 'Connection timeout', '$' => '20'],
                    ],
                ],
            ],
        ];

        try {
            $response = $this->http()
                ->post($this->restUrl("workspaces/{$ws}/datastores"), $payload);
            return $response->status() === 201;
        } catch (\Throwable $e) {
            Log::error('GeoServer createPostGISDatastore failed', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * S'assure que le workspace et le datastore existent ; les crée si besoin.
     */
    public function ensureWorkspaceAndDatastore(): bool
    {
        if (! $this->workspaceExists($this->workspace)) {
            if (! $this->createWorkspace($this->workspace)) {
                return false;
            }
        }
        if (! $this->datastoreExists()) {
            if (! $this->createPostGISDatastore()) {
                return false;
            }
        }
        return true;
    }

    // ── Feature Types ────────────────────────────────────────────────────────

    public function featureTypeExists(string $layerName, ?string $workspace = null, ?string $store = null): bool
    {
        $ws = $workspace ?? $this->workspace;
        $ds = $store ?? $this->datastore;
        try {
            return $this->http()
                ->get($this->restUrl("workspaces/{$ws}/datastores/{$ds}/featuretypes/{$layerName}"))
                ->successful();
        } catch (\Throwable) {
            return false;
        }
    }

    public function createFeatureType(SigLayer $layer, ?string $workspace = null, ?string $store = null): bool
    {
        $ws         = $workspace ?? ($layer->geoserver_workspace ?? $this->workspace);
        $ds         = $store ?? $this->datastore;
        $layerName  = $layer->geoserver_layer ?? $layer->code;
        $crsCode    = $layer->crs?->code ?? 'EPSG:4326';

        $payload = [
            'featureType' => [
                'name'          => $layerName,
                'nativeName'    => $layerName,
                'title'         => $layer->name,
                'abstract'      => $layer->abstract ?? '',
                'srs'           => $crsCode,
                'nativeSRS'     => $crsCode,
                'projectionPolicy' => 'REPROJECT_TO_DECLARED',
                'enabled'       => true,
                'advertised'    => true,
            ],
        ];

        // Ajouter le bbox si disponible
        if ($layer->bbox_min_x !== null) {
            $payload['featureType']['nativeBoundingBox'] = [
                'minx' => $layer->bbox_min_x,
                'miny' => $layer->bbox_min_y,
                'maxx' => $layer->bbox_max_x,
                'maxy' => $layer->bbox_max_y,
                'crs'  => $crsCode,
            ];
            $payload['featureType']['latLonBoundingBox'] = [
                'minx' => $layer->bbox_min_x,
                'miny' => $layer->bbox_min_y,
                'maxx' => $layer->bbox_max_x,
                'maxy' => $layer->bbox_max_y,
                'crs'  => 'EPSG:4326',
            ];
        }

        try {
            $response = $this->http()
                ->post($this->restUrl("workspaces/{$ws}/datastores/{$ds}/featuretypes"), $payload);
            return $response->status() === 201;
        } catch (\Throwable $e) {
            Log::error('GeoServer createFeatureType failed', [
                'layer' => $layerName,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    public function updateFeatureType(SigLayer $layer, ?string $workspace = null, ?string $store = null): bool
    {
        $ws        = $workspace ?? ($layer->geoserver_workspace ?? $this->workspace);
        $ds        = $store ?? $this->datastore;
        $layerName = $layer->geoserver_layer ?? $layer->code;
        $crsCode   = $layer->crs?->code ?? 'EPSG:4326';

        $payload = [
            'featureType' => [
                'title'    => $layer->name,
                'abstract' => $layer->abstract ?? '',
                'srs'      => $crsCode,
                'enabled'  => true,
            ],
        ];

        if ($layer->bbox_min_x !== null) {
            $payload['featureType']['nativeBoundingBox'] = [
                'minx' => $layer->bbox_min_x,
                'miny' => $layer->bbox_min_y,
                'maxx' => $layer->bbox_max_x,
                'maxy' => $layer->bbox_max_y,
                'crs'  => $crsCode,
            ];
            $payload['featureType']['latLonBoundingBox'] = [
                'minx' => $layer->bbox_min_x,
                'miny' => $layer->bbox_min_y,
                'maxx' => $layer->bbox_max_x,
                'maxy' => $layer->bbox_max_y,
                'crs'  => 'EPSG:4326',
            ];
        }

        try {
            $response = $this->http()
                ->put($this->restUrl("workspaces/{$ws}/datastores/{$ds}/featuretypes/{$layerName}"), $payload);
            return $response->successful();
        } catch (\Throwable $e) {
            Log::error('GeoServer updateFeatureType failed', ['layer' => $layerName, 'error' => $e->getMessage()]);
            return false;
        }
    }

    public function deleteFeatureType(string $layerName, ?string $workspace = null, ?string $store = null): bool
    {
        $ws = $workspace ?? $this->workspace;
        $ds = $store ?? $this->datastore;
        try {
            $response = $this->http()
                ->delete($this->restUrl("workspaces/{$ws}/datastores/{$ds}/featuretypes/{$layerName}?recurse=true"));
            return $response->successful();
        } catch (\Throwable $e) {
            Log::error('GeoServer deleteFeatureType failed', ['layer' => $layerName, 'error' => $e->getMessage()]);
            return false;
        }
    }

    // ── Styles (SLD) ────────────────────────────────────────────────────────

    public function styleExists(string $name, ?string $workspace = null): bool
    {
        $path = $workspace
            ? "workspaces/{$workspace}/styles/{$name}"
            : "styles/{$name}";
        try {
            return $this->http()->get($this->restUrl($path))->successful();
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * Crée un style depuis un contenu SLD XML.
     */
    public function createStyle(string $name, string $sldContent, ?string $workspace = null): bool
    {
        $path = $workspace
            ? "workspaces/{$workspace}/styles"
            : 'styles';

        try {
            // 1) Créer l'entrée de style
            $res = Http::withBasicAuth($this->user, $this->password)
                ->timeout(config('sig.geoserver.timeout', 30))
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post($this->restUrl($path), ['style' => ['name' => $name, 'filename' => $name . '.sld']]);

            if (! $res->status() === 201) return false;

            // 2) Uploader le SLD
            $uploadPath = $workspace
                ? "workspaces/{$workspace}/styles/{$name}"
                : "styles/{$name}";

            $res2 = Http::withBasicAuth($this->user, $this->password)
                ->timeout(config('sig.geoserver.timeout', 30))
                ->withHeaders(['Content-Type' => 'application/vnd.ogc.sld+xml'])
                ->withBody($sldContent, 'application/vnd.ogc.sld+xml')
                ->put($this->restUrl($uploadPath));

            return $res2->successful();
        } catch (\Throwable $e) {
            Log::error('GeoServer createStyle failed', ['name' => $name, 'error' => $e->getMessage()]);
            return false;
        }
    }

    public function setLayerDefaultStyle(string $layerName, string $styleName, ?string $workspace = null): bool
    {
        $ws = $workspace ?? $this->workspace;
        try {
            $response = $this->http()
                ->put($this->restUrl("layers/{$ws}:{$layerName}"), [
                    'layer' => [
                        'defaultStyle' => ['name' => $styleName],
                    ],
                ]);
            return $response->successful();
        } catch (\Throwable $e) {
            Log::error('GeoServer setLayerDefaultStyle failed', ['layer' => $layerName, 'error' => $e->getMessage()]);
            return false;
        }
    }

    // ── Layers ───────────────────────────────────────────────────────────────

    public function getLayers(?string $workspace = null): array
    {
        $ws = $workspace ?? $this->workspace;
        try {
            $response = $this->http()->get($this->restUrl("workspaces/{$ws}/layers"));
            return $response->successful()
                ? ($response->json()['layers']['layer'] ?? [])
                : [];
        } catch (\Throwable $e) {
            Log::error('GeoServer getLayers failed', ['workspace' => $ws, 'error' => $e->getMessage()]);
            return [];
        }
    }

    public function getLayerDetails(string $layerName, ?string $workspace = null): ?array
    {
        $ws = $workspace ?? $this->workspace;
        try {
            $response = $this->http()->get($this->restUrl("workspaces/{$ws}/layers/{$layerName}"));
            return $response->successful() ? $response->json() : null;
        } catch (\Throwable) {
            return null;
        }
    }

    // ── Opérations haut niveau ───────────────────────────────────────────────

    /**
     * Publie une couche SigLayer sur GeoServer depuis PostGIS.
     * Retourne ['success' => bool, 'message' => string].
     */
    public function publishLayer(SigLayer $layer): array
    {
        $layerName = $layer->geoserver_layer ?? $layer->code;
        $ws        = $layer->geoserver_workspace ?? $this->workspace;

        if (! $layerName) {
            return ['success' => false, 'message' => 'Nom de couche GeoServer non défini.'];
        }

        // 1. S'assurer que workspace + datastore existent
        if (! $this->ensureWorkspaceAndDatastore()) {
            return ['success' => false, 'message' => 'Impossible de créer le workspace/datastore GeoServer.'];
        }

        // 2. Publier ou mettre à jour le featuretype
        if ($this->featureTypeExists($layerName, $ws)) {
            $ok = $this->updateFeatureType($layer, $ws);
            $verb = 'mis à jour';
        } else {
            $ok = $this->createFeatureType($layer, $ws);
            $verb = 'publié';
        }

        if (! $ok) {
            return ['success' => false, 'message' => "Échec de la publication du featuretype « {$layerName} »."];
        }

        // 3. Appliquer le style par défaut si configuré
        if ($layer->default_style) {
            $this->setLayerDefaultStyle($layerName, $layer->default_style, $ws);
        }

        // 4. Enregistrer / mettre à jour les OgcServices en DB (atomique)
        DB::transaction(function () use ($layer, $ws, $layerName): void {
            OgcService::updateOrCreate(
                ['sig_layer_id' => $layer->id, 'service_type' => 'WMS'],
                [
                    'service_url'  => "{$this->baseUrl}/{$ws}/wms",
                    'layer_name'   => "{$ws}:{$layerName}",
                    'style_name'   => $layer->default_style,
                    'is_active'    => true,
                    'published_at' => now(),
                    'last_sync_at' => now(),
                ]
            );

            OgcService::updateOrCreate(
                ['sig_layer_id' => $layer->id, 'service_type' => 'WFS'],
                [
                    'service_url'  => "{$this->baseUrl}/{$ws}/wfs",
                    'layer_name'   => "{$ws}:{$layerName}",
                    'is_active'    => true,
                    'published_at' => now(),
                    'last_sync_at' => now(),
                ]
            );
        });

        Log::info("GeoServer: couche {$layerName} {$verb}.", ['layer_id' => $layer->id]);

        return ['success' => true, 'message' => "Couche « {$layer->name} » {$verb} sur GeoServer."];
    }

    /**
     * Retire une couche de GeoServer et désactive ses OgcServices.
     */
    public function unpublishLayer(SigLayer $layer): array
    {
        $layerName = $layer->geoserver_layer ?? $layer->code;
        $ws        = $layer->geoserver_workspace ?? $this->workspace;

        if (! $layerName) {
            return ['success' => false, 'message' => 'Nom de couche GeoServer non défini.'];
        }

        if (! $this->featureTypeExists($layerName, $ws)) {
            return ['success' => false, 'message' => "La couche « {$layerName} » n'existe pas sur GeoServer."];
        }

        $ok = $this->deleteFeatureType($layerName, $ws);

        if ($ok) {
            OgcService::where('sig_layer_id', $layer->id)
                ->update(['is_active' => false, 'last_sync_at' => now()]);

            Log::info("GeoServer: couche {$layerName} supprimée.", ['layer_id' => $layer->id]);
            return ['success' => true, 'message' => "Couche « {$layer->name} » retirée de GeoServer."];
        }

        return ['success' => false, 'message' => "Échec de la suppression de « {$layerName} » sur GeoServer."];
    }

    /**
     * Synchronise uniquement les métadonnées (titre, abstract, bbox) sans recréer.
     */
    public function syncLayerMetadata(SigLayer $layer): array
    {
        $layerName = $layer->geoserver_layer ?? $layer->code;
        $ws        = $layer->geoserver_workspace ?? $this->workspace;

        if (! $this->featureTypeExists($layerName, $ws)) {
            return ['success' => false, 'message' => "Couche non publiée. Utilisez « Publier » d'abord."];
        }

        $ok = $this->updateFeatureType($layer, $ws);

        if ($ok) {
            OgcService::where('sig_layer_id', $layer->id)
                ->update(['last_sync_at' => now()]);
        }

        return $ok
            ? ['success' => true,  'message' => "Métadonnées de « {$layer->name} » synchronisées."]
            : ['success' => false, 'message' => "Échec de la synchronisation."];
    }

    // ── Capabilities URLs ────────────────────────────────────────────────────

    public function getWmsCapabilitiesUrl(?string $workspace = null): string
    {
        $ws = $workspace ?? $this->workspace;
        return "{$this->baseUrl}/{$ws}/wms?SERVICE=WMS&VERSION=1.3.0&REQUEST=GetCapabilities";
    }

    public function getWfsCapabilitiesUrl(?string $workspace = null): string
    {
        $ws = $workspace ?? $this->workspace;
        return "{$this->baseUrl}/{$ws}/wfs?SERVICE=WFS&VERSION=2.0.0&REQUEST=GetCapabilities";
    }

    public function getWmsTileUrl(string $layerName, ?string $workspace = null): string
    {
        $ws = $workspace ?? $this->workspace;
        return "{$this->baseUrl}/{$ws}/wms?SERVICE=WMS&VERSION=1.1.1&REQUEST=GetMap"
             . "&LAYERS={$ws}:{$layerName}&FORMAT=image/png&TRANSPARENT=true"
             . "&WIDTH=256&HEIGHT=256&SRS=EPSG:4326&BBOX={bbox-epsg-4326}";
    }
}
