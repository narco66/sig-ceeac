<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $layer->name }} — Portail Open Data CEEAC</title>
    <meta name="description" content="{{ Str::limit($layer->abstract, 160) }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ol@v9.2.4/ol.css">
    @vite(['resources/css/app.css'])
    <style>
        :root { --ceeac-blue: #1A3A5C; }
        body { background: #f4f6f9; }
        .od-navbar { background: #fff; border-bottom: 1px solid #e5e9f0; padding: 12px 0; }
        .od-navbar a { color: var(--ceeac-blue); text-decoration: none; font-weight: 600; }
        .meta-table th { width: 200px; color: #6b7280; font-weight: normal; font-size: 13px; padding: .5rem 1.5rem; }
        .meta-table td { font-size: 13px; }
    </style>
</head>
<body>

<div class="od-navbar">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="{{ route('opendata.index') }}" class="d-flex align-items-center gap-2">
            <div style="width:36px;height:36px;background:var(--ceeac-blue);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:13px;">SIG</div>
            <div>
                <div style="font-size:14px;font-weight:800;color:var(--ceeac-blue);">SIG-CEEAC</div>
                <div style="font-size:10px;color:#6b7280;margin-top:-2px;">Portail Open Data</div>
            </div>
        </a>
        <a href="{{ route('opendata.index') }}" style="font-size:13px;">
            <i class="bi bi-arrow-left me-1"></i> Retour au catalogue
        </a>
    </div>
</div>

<div class="container py-4">
    <nav aria-label="breadcrumb" style="font-size:13px;">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('opendata.index') }}">Portail Open Data</a></li>
            <li class="breadcrumb-item active">{{ Str::limit($layer->name, 50) }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">

            {{-- Entête --}}
            <div class="bg-white rounded-3 border p-4 mb-4">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-info"><i class="bi bi-layers me-1"></i>Couche SIG</span>
                    @if($layer->geometry_type)
                    <span class="badge bg-light text-dark border" style="font-size:11px;">{{ $layer->geometry_type }}</span>
                    @endif
                    @if($layer->on_geoserver)
                    <span class="badge bg-success"><i class="bi bi-cloud me-1"></i>WMS disponible</span>
                    @endif
                    @if($layer->category)
                    <span class="badge bg-light text-dark border" style="font-size:11px;">{{ $layer->category->name }}</span>
                    @endif
                </div>
                <h1 style="font-size:1.5rem;font-weight:800;color:var(--ceeac-blue);">{{ $layer->name }}</h1>
                <p class="text-muted mb-0" style="font-family:monospace;font-size:12px;">{{ $layer->code }}</p>
            </div>

            {{-- Aperçu carte WMS --}}
            @if($layer->on_geoserver && $layer->geoserver_layer)
            <div class="bg-white rounded-3 border mb-4">
                <div class="p-3 border-bottom d-flex align-items-center justify-content-between">
                    <h5 class="fw-bold mb-0" style="color:var(--ceeac-blue);font-size:15px;">
                        <i class="bi bi-map me-2"></i>Aperçu cartographique
                    </h5>
                    <span class="badge bg-success">WMS Live</span>
                </div>
                <div id="layer-map" style="height:320px;border-radius:0 0 12px 12px;"></div>
            </div>
            @endif

            {{-- Description --}}
            @if($layer->abstract)
            <div class="bg-white rounded-3 border p-4 mb-4">
                <h5 class="fw-bold mb-3" style="color:var(--ceeac-blue);font-size:15px;">
                    <i class="bi bi-file-text me-2"></i>Description
                </h5>
                <p style="font-size:14px;line-height:1.8;">{{ $layer->abstract }}</p>
            </div>
            @endif

            {{-- Métadonnées --}}
            <div class="bg-white rounded-3 border mb-4">
                <div class="p-4 border-bottom">
                    <h5 class="fw-bold mb-0" style="color:var(--ceeac-blue);font-size:15px;">
                        <i class="bi bi-card-list me-2"></i>Métadonnées techniques
                    </h5>
                </div>
                <table class="table meta-table mb-0">
                    <tbody>
                        <tr><th>Type de géométrie</th><td>{{ $layer->geometry_type ?? '—' }}</td></tr>
                        <tr><th>Système de coord.</th><td>{{ $layer->crs?->name ?? ($layer->srid ? 'EPSG:'.$layer->srid : '—') }}</td></tr>
                        <tr><th>Source</th><td>{{ ucfirst($layer->source_type ?? '—') }}</td></tr>
                        @if($layer->source_url)
                        <tr>
                            <th>URL source</th>
                            <td><a href="{{ $layer->source_url }}" target="_blank" rel="noopener" style="font-size:12px;word-break:break-all;">{{ $layer->source_url }}</a></td>
                        </tr>
                        @endif
                        @if($layer->bbox_min_x !== null)
                        <tr>
                            <th>Étendue spatiale</th>
                            <td style="font-family:monospace;font-size:12px;">
                                [{{ $layer->bbox_min_x }}, {{ $layer->bbox_min_y }}] → [{{ $layer->bbox_max_x }}, {{ $layer->bbox_max_y }}]
                            </td>
                        </tr>
                        @endif
                        @if($layer->feature_count)
                        <tr><th>Nb. d'entités</th><td>{{ number_format($layer->feature_count, 0, ',', ' ') }}</td></tr>
                        @endif
                        <tr><th>Mise à jour</th><td>{{ $layer->updated_at->format('d/m/Y') }}</td></tr>
                    </tbody>
                </table>
            </div>

            {{-- Pays --}}
            @if($layer->countries->isNotEmpty())
            <div class="bg-white rounded-3 border p-4 mb-4">
                <h5 class="fw-bold mb-3" style="color:var(--ceeac-blue);font-size:15px;">
                    <i class="bi bi-flag me-2"></i>Pays membres concernés
                </h5>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($layer->countries as $country)
                    <span class="badge bg-light text-dark border px-3 py-2" style="font-size:12px;">{{ $country->name }}</span>
                    @endforeach
                </div>
            </div>
            @endif

        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">

            {{-- Téléchargement --}}
            <div class="bg-white rounded-3 border p-4 mb-4">
                <h5 class="fw-bold mb-3" style="color:var(--ceeac-blue);font-size:15px;">
                    <i class="bi bi-cloud-download me-2"></i>Accéder aux données
                </h5>
                @if($layer->is_downloadable && $layer->hasFile())
                @auth
                <a href="{{ route('layers.download', $layer) }}"
                   class="btn w-100 mb-2 fw-semibold"
                   style="background:var(--ceeac-blue);color:#fff;border-radius:8px;padding:12px;">
                    <i class="bi bi-download me-2"></i>Télécharger
                    @if($layer->file_size_bytes)
                    <span class="badge bg-white text-dark ms-1" style="font-size:10px;">
                        {{ round($layer->file_size_bytes / 1048576, 1) }} Mo
                    </span>
                    @endif
                </a>
                @else
                <a href="{{ route('login') }}"
                   class="btn w-100 mb-2"
                   style="background:#e9ecef;color:#374151;border-radius:8px;padding:12px;">
                    <i class="bi bi-person me-2"></i>Connexion pour télécharger
                </a>
                @endauth
                @endif

                @if($layer->on_geoserver && $layer->geoserver_layer)
                <div class="mt-3">
                    <div class="fw-semibold mb-2" style="font-size:12px;color:#6b7280;text-transform:uppercase;letter-spacing:.4px;">Services OGC</div>
                    @php
                        $geoBase = config('sig.geoserver.public_url', config('sig.geoserver.url'));
                        $ws      = config('sig.geoserver.workspace', 'ceeac');
                    @endphp
                    <div class="d-flex flex-column gap-2">
                        <div class="border rounded p-2" style="font-size:11px;font-family:monospace;word-break:break-all;background:#f8f9fa;">
                            <span class="badge bg-light text-dark border mb-1">WMS</span><br>
                            {{ $geoBase }}/{{ $ws }}/wms?SERVICE=WMS&VERSION=1.3.0&REQUEST=GetCapabilities
                        </div>
                        <div class="border rounded p-2" style="font-size:11px;font-family:monospace;word-break:break-all;background:#f8f9fa;">
                            <span class="badge bg-light text-dark border mb-1">WFS</span><br>
                            {{ $geoBase }}/{{ $ws }}/wfs?SERVICE=WFS&VERSION=2.0.0&REQUEST=GetCapabilities
                        </div>
                    </div>
                </div>
                @endif

                @if(!$layer->hasFile() && !$layer->on_geoserver)
                <div class="text-center text-muted" style="font-size:13px;">
                    <i class="bi bi-file-x fs-2 d-block mb-2 opacity-25"></i>
                    Aucun accès direct disponible
                </div>
                @endif
            </div>

            {{-- Infos --}}
            <div class="bg-white rounded-3 border p-4">
                <h5 class="fw-bold mb-3" style="color:var(--ceeac-blue);font-size:15px;">
                    <i class="bi bi-info-circle me-2"></i>Informations
                </h5>
                <div class="d-flex flex-column gap-2" style="font-size:13px;">
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Code</span>
                        <code style="font-size:12px;">{{ $layer->code }}</code>
                    </div>
                    @if($layer->owner)
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Publié par</span>
                        <span>{{ $layer->owner->name }}</span>
                    </div>
                    @endif
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Mis à jour</span>
                        <span>{{ $layer->updated_at->format('d/m/Y') }}</span>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-top">
                    <a href="{{ route('opendata.index') }}" class="btn btn-outline-secondary btn-sm w-100">
                        <i class="bi bi-arrow-left me-1"></i>Retour au catalogue
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

@if($layer->on_geoserver && $layer->geoserver_layer)
<script src="https://cdn.jsdelivr.net/npm/ol@v9.2.4/dist/ol.js"></script>
<script>
(function () {
    const geoBase = '{{ config('sig.geoserver.public_url', config('sig.geoserver.url')) }}';
    const ws      = '{{ config('sig.geoserver.workspace', 'ceeac') }}';
    const layerName = '{{ $layer->geoserver_layer }}';

    const map = new ol.Map({
        target: 'layer-map',
        layers: [
            new ol.layer.Tile({ source: new ol.source.OSM() }),
            new ol.layer.Image({
                source: new ol.source.ImageWMS({
                    url: `${geoBase}/${ws}/wms`,
                    params: { LAYERS: layerName, TILED: true },
                    serverType: 'geoserver',
                }),
                opacity: 0.75,
            }),
        ],
        view: new ol.View({ center: ol.proj.fromLonLat([18, 0]), zoom: 4 }),
    });

    @if($layer->bbox_min_x !== null)
    map.getView().fit(
        ol.proj.transformExtent(
            [{{ $layer->bbox_min_x }}, {{ $layer->bbox_min_y }}, {{ $layer->bbox_max_x }}, {{ $layer->bbox_max_y }}],
            'EPSG:4326', 'EPSG:3857'
        ),
        { padding: [20, 20, 20, 20], maxZoom: 12 }
    );
    @else
    map.getView().fit(
        ol.proj.transformExtent([-18, -17, 28, 23], 'EPSG:4326', 'EPSG:3857'),
        { padding: [20, 20, 20, 20] }
    );
    @endif
})();
</script>
@endif
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
