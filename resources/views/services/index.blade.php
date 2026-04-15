@php
    $title = 'Services OGC';
    $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Services OGC'],
    ];
@endphp

<x-app-layout>
    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title"><i class="bi bi-cloud-upload-fill me-2 text-ceeac"></i>Services OGC</h1>
            <p class="sig-page-subtitle">Endpoints WMS, WFS et WCS exposés par le serveur GeoServer CEEAC</p>
        </div>
    </div>

    {{-- Statut GeoServer --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="sig-card h-100">
                <div class="sig-card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="width:52px;height:52px;background:{{ $geoStatus ? '#e8f5e9' : '#fdecea' }};flex-shrink:0;">
                        <i class="bi {{ $geoStatus ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }} fs-3"
                           style="color:{{ $geoStatus ? '#198754' : '#dc3545' }};"></i>
                    </div>
                    <div>
                        <div class="fw-bold" style="font-size:14px;">Serveur GeoServer</div>
                        <div style="font-size:12px;color:{{ $geoStatus ? '#198754' : '#dc3545' }};">
                            {{ $geoStatus ? 'En ligne' : 'Hors ligne' }}
                        </div>
                        <div class="text-muted" style="font-size:11px;">{{ $config['url'] ?? '—' }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="sig-card h-100 text-center py-3">
                <div class="fw-bold fs-3 text-ceeac">{{ $kpis['wms_count'] }}</div>
                <div style="font-size:11px;color:#6c757d;font-weight:600;text-transform:uppercase;letter-spacing:.4px;">Services WMS actifs</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="sig-card h-100 text-center py-3">
                <div class="fw-bold fs-3 text-ceeac">{{ $kpis['wfs_count'] }}</div>
                <div style="font-size:11px;color:#6c757d;font-weight:600;text-transform:uppercase;letter-spacing:.4px;">Services WFS actifs</div>
            </div>
        </div>
    </div>

    {{-- Endpoints principaux --}}
    <div class="sig-card mb-4">
        <div class="sig-card-header">
            <h6 class="sig-card-title"><i class="bi bi-link-45deg me-2 text-ceeac"></i>Endpoints GetCapabilities</h6>
        </div>
        <div class="sig-card-body p-0">
            @foreach([
                ['WMS', 'WMS 1.3.0', $wmsCapabilitiesUrl, 'Visualisation cartographique (raster/vecteur)'],
                ['WFS', 'WFS 2.0.0', $wfsCapabilitiesUrl, 'Accès aux données géographiques en lecture/écriture'],
                ['WCS', 'WCS 2.0.1', $wcsCapabilitiesUrl, 'Accès aux données raster (couvertures)'],
            ] as [$type, $version, $url, $desc])
            <div class="d-flex align-items-center px-4 py-3 border-bottom gap-3">
                <span class="badge fw-bold" style="font-size:11px;background:#1A3A5C;min-width:44px;text-align:center;">{{ $type }}</span>
                <div class="flex-grow-1">
                    <div class="fw-semibold" style="font-size:13px;">{{ $version }}</div>
                    <div class="text-muted" style="font-size:11px;">{{ $desc }}</div>
                </div>
                <div class="d-flex align-items-center gap-2 text-muted" style="font-size:11px;max-width:50%;">
                    <code style="word-break:break-all;font-size:11px;">{{ $url }}</code>
                </div>
                <a href="{{ $url }}" target="_blank" rel="noopener"
                   class="btn btn-sm btn-outline-secondary flex-shrink-0"
                   title="Ouvrir le GetCapabilities">
                    <i class="bi bi-box-arrow-up-right"></i>
                </a>
            </div>
            @endforeach
        </div>
    </div>

    <div class="row g-4">
        {{-- Services WMS --}}
        <div class="col-md-6">
            <div class="sig-card h-100">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-map me-2 text-ceeac"></i>Services WMS ({{ $wmsServices->count() }})</h6>
                </div>
                <div class="sig-card-body p-0" style="max-height:480px;overflow-y:auto;">
                    @forelse($wmsServices as $svc)
                    <div class="px-4 py-3 border-bottom" style="font-size:12.5px;">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-layers text-ceeac mt-1 flex-shrink-0"></i>
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-semibold text-truncate">
                                    @if($svc->layer)
                                    <a href="{{ route('layers.show', $svc->layer) }}" class="text-decoration-none">
                                        {{ $svc->layer->name }}
                                    </a>
                                    @else
                                    {{ $svc->layer_name }}
                                    @endif
                                </div>
                                <div class="text-muted" style="font-size:11px;">
                                    <span class="me-2">{{ $svc->layer?->category?->name ?? '—' }}</span>
                                    @if($svc->last_sync_at)
                                    · Sync {{ $svc->last_sync_at->diffForHumans() }}
                                    @endif
                                </div>
                                <code class="text-muted d-block text-truncate" style="font-size:10px;" title="{{ $svc->service_url }}">
                                    {{ $svc->service_url }}
                                </code>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-cloud-slash fs-2 d-block mb-2 opacity-25"></i>
                        Aucun service WMS publié.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Services WFS --}}
        <div class="col-md-6">
            <div class="sig-card h-100">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-database-fill-up me-2 text-ceeac"></i>Services WFS ({{ $wfsServices->count() }})</h6>
                </div>
                <div class="sig-card-body p-0" style="max-height:480px;overflow-y:auto;">
                    @forelse($wfsServices as $svc)
                    <div class="px-4 py-3 border-bottom" style="font-size:12.5px;">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-diagram-3 text-ceeac mt-1 flex-shrink-0"></i>
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-semibold text-truncate">
                                    @if($svc->layer)
                                    <a href="{{ route('layers.show', $svc->layer) }}" class="text-decoration-none">
                                        {{ $svc->layer->name }}
                                    </a>
                                    @else
                                    {{ $svc->layer_name }}
                                    @endif
                                </div>
                                <div class="text-muted" style="font-size:11px;">
                                    Workspace : <code>{{ $svc->workspace?->name ?? '—' }}</code>
                                </div>
                                <code class="text-muted d-block text-truncate" style="font-size:10px;" title="{{ $svc->service_url }}">
                                    {{ $svc->service_url }}
                                </code>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-cloud-slash fs-2 d-block mb-2 opacity-25"></i>
                        Aucun service WFS publié.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Aide d'intégration --}}
    <div class="sig-card mt-4">
        <div class="sig-card-header">
            <h6 class="sig-card-title"><i class="bi bi-code-square me-2 text-ceeac"></i>Intégration dans un client SIG</h6>
        </div>
        <div class="sig-card-body">
            <div class="row g-4">
                <div class="col-md-6">
                    <h6 class="fw-bold mb-2" style="font-size:13px;">QGIS — Ajouter une couche WMS</h6>
                    <ol class="text-muted mb-0" style="font-size:12.5px;line-height:1.8;padding-left:1.2rem;">
                        <li>Couche → Ajouter une couche → WMS/WMTS</li>
                        <li>Nouveau → saisir l'URL GetCapabilities WMS</li>
                        <li>Connecter → Sélectionner la couche souhaitée</li>
                    </ol>
                </div>
                <div class="col-md-6">
                    <h6 class="fw-bold mb-2" style="font-size:13px;">OpenLayers 9 — Intégration WMS</h6>
                    <pre class="bg-light rounded p-2 mb-0" style="font-size:11px;overflow-x:auto;">new ol.layer.Tile({
  source: new ol.source.TileWMS({
    url: '{{ rtrim($config['url'] ?? '', '/') }}/wms',
    params: { LAYERS: 'workspace:layer' }
  })
});</pre>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
