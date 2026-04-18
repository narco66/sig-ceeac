@php
    $title = 'Carte interactive';
    $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Carte interactive'],
    ];
@endphp

<x-app-layout>
    {{-- Styles spécifiques à la carte (plein écran sous le header) --}}
    @push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ol@v9.2.4/ol.css">
    <style>
        /* Carte plein écran dans le conteneur principal */
        #map-wrap {
            position: relative;
            height: calc(100vh - 140px);
            min-height: 500px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0,0,0,.12);
        }
        #map {
            width: 100%;
            height: 100%;
            background: #e8ecef;
        }

        /* Panneau couches */
        #layer-panel {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 280px;
            max-height: calc(100% - 20px);
            background: rgba(255,255,255,.97);
            border-radius: 10px;
            box-shadow: 0 4px 16px rgba(0,0,0,.18);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            font-size: 13px;
            transition: width .2s;
        }
        #layer-panel.collapsed { width: 42px; overflow: hidden; }
        #layer-panel-header {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            background: var(--ceeac-blue-dark, #1a3a5c);
            color: #fff;
            border-radius: 10px 10px 0 0;
            flex-shrink: 0;
            cursor: pointer;
            user-select: none;
        }
        #layer-panel-body {
            overflow-y: auto;
            flex: 1;
            padding: 8px 0;
        }
        .layer-group-title {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .8px;
            color: #6b7280;
            padding: 8px 14px 4px;
            border-top: 1px solid #f0f0f0;
        }
        .layer-group-title:first-child { border-top: none; }
        .layer-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 5px 14px;
            cursor: pointer;
            transition: background .15s;
        }
        .layer-item:hover { background: #f5f8ff; }
        .layer-item input[type=checkbox] { cursor: pointer; accent-color: var(--ceeac-blue, #2563eb); }
        .layer-item-name { flex: 1; line-height: 1.3; }
        .layer-opacity-wrap { display: flex; align-items: center; gap: 4px; padding: 2px 14px 6px 36px; }
        .layer-opacity-wrap input[type=range] {
            flex: 1; height: 3px; cursor: pointer; accent-color: var(--ceeac-blue, #2563eb);
        }
        .layer-opacity-label { font-size: 10px; color: #9ca3af; min-width: 28px; text-align: right; }

        /* Toolbar flottante gauche */
        #map-toolbar {
            position: absolute;
            top: 10px;
            left: 10px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            z-index: 1000;
        }
        .map-btn {
            width: 36px; height: 36px;
            background: rgba(255,255,255,.96);
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,.2);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            color: var(--ceeac-blue-dark, #1a3a5c);
            font-size: 15px;
            transition: background .15s, color .15s;
        }
        .map-btn:hover { background: var(--ceeac-blue-dark, #1a3a5c); color: #fff; }
        .map-btn.active { background: var(--ceeac-blue-dark, #1a3a5c); color: #fff; }

        /* Infobulle clic */
        #map-popup {
            position: absolute;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 10px 14px;
            min-width: 180px;
            max-width: 300px;
            box-shadow: 0 4px 14px rgba(0,0,0,.15);
            font-size: 12px;
            z-index: 1100;
            display: none;
        }
        #map-popup-close {
            position: absolute; top: 6px; right: 8px;
            cursor: pointer; color: #9ca3af; font-size: 14px;
        }
        #map-popup-close:hover { color: #111; }

        /* Barre de coordonnées */
        #map-coords {
            position: absolute;
            bottom: 8px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0,0,0,.6);
            color: #fff;
            font-size: 11px;
            padding: 3px 10px;
            border-radius: 20px;
            z-index: 900;
            pointer-events: none;
            font-family: monospace;
            letter-spacing: .4px;
        }

        /* Fond de carte selector */
        #basemap-selector {
            position: absolute;
            bottom: 36px;
            left: 10px;
            z-index: 1000;
            display: flex;
            gap: 6px;
        }
        .basemap-btn {
            background: rgba(255,255,255,.95);
            border: 2px solid transparent;
            border-radius: 6px;
            padding: 4px 10px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            color: #374151;
            box-shadow: 0 2px 6px rgba(0,0,0,.15);
            transition: all .15s;
        }
        .basemap-btn:hover { border-color: var(--ceeac-blue, #2563eb); }
        .basemap-btn.active { border-color: var(--ceeac-blue-dark, #1a3a5c); background: var(--ceeac-blue-dark, #1a3a5c); color: #fff; }

        /* OL overrides */
        .ol-zoom { display: none; } /* On utilise nos propres boutons */
        .ol-attribution { bottom: 28px; right: 292px; }
    </style>
    @endpush

    {{-- Header --}}
    <div class="sig-page-header mb-3">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-map me-2 text-ceeac"></i>Carte interactive
            </h1>
            <p class="sig-page-subtitle">
                {{ $layers->count() }} couche(s) disponible(s) · Zone CEEAC
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('layers.index') }}" class="btn-ceeac-outline" style="font-size:13px;">
                <i class="bi bi-layers me-1"></i> Gérer les couches
            </a>
        </div>
    </div>

    {{-- Conteneur carte --}}
    <div id="map-wrap">
        <div id="map"></div>

        {{-- Toolbar --}}
        <div id="map-toolbar">
            <button class="map-btn" id="btn-zoom-in" title="Zoom +"><i class="bi bi-plus-lg"></i></button>
            <button class="map-btn" id="btn-zoom-out" title="Zoom −"><i class="bi bi-dash-lg"></i></button>
            <button class="map-btn" id="btn-home" title="Vue initiale"><i class="bi bi-house"></i></button>
            <div style="height:6px;"></div>
            <button class="map-btn" id="btn-info" title="Identifier une entité"><i class="bi bi-cursor-text"></i></button>
            <button class="map-btn" id="btn-measure" title="Mesurer une distance"><i class="bi bi-rulers"></i></button>
            <div style="height:6px;"></div>
            <button class="map-btn" id="btn-fullscreen" title="Plein écran"><i class="bi bi-fullscreen"></i></button>
        </div>

        {{-- Panneau couches --}}
        <div id="layer-panel">
            <div id="layer-panel-header" onclick="toggleLayerPanel()">
                <i class="bi bi-layers-fill" style="font-size:14px;flex-shrink:0;"></i>
                <span id="layer-panel-title" style="font-size:13px;font-weight:600;white-space:nowrap;overflow:hidden;">
                    Couches ({{ $layers->count() }})
                </span>
                <i class="bi bi-chevron-right ms-auto" id="layer-panel-chevron" style="font-size:11px;transition:transform .2s;"></i>
            </div>
            <div style="padding:6px 12px;background:#fffbeb;border-bottom:1px solid #fde68a;font-size:10.5px;color:#92400e;display:flex;align-items:center;gap:6px;">
                <i class="bi bi-info-circle-fill" style="flex-shrink:0;color:#d97706;"></i>
                <span>Les couches s'affichent en emprise (BBox) jusqu'à publication GeoServer.</span>
            </div>
            <div id="layer-panel-body">
                @forelse($layersByCategory as $categoryName => $catLayers)
                <div class="layer-group-title">
                    <i class="bi bi-folder2-open me-1"></i>{{ $categoryName }}
                </div>
                @foreach($catLayers as $layer)
                @php
                    $canRender = $layer->on_geoserver
                        || ($layer->source_type === 'wms' && $layer->source_url)
                        || ($layer->source_type === 'wfs' && $layer->source_url)
                        || ($layer->source_type === 'xyz' && $layer->source_url)
                        || $layer->bbox_min_x !== null;
                    $renderMode = match(true) {
                        $layer->on_geoserver => 'wms',
                        $layer->source_type === 'wms' && $layer->source_url => 'wms-ext',
                        $layer->source_type === 'wfs' && $layer->source_url => 'wfs',
                        $layer->source_type === 'xyz' && $layer->source_url => 'xyz',
                        $layer->bbox_min_x !== null => 'bbox',
                        default => 'none',
                    };
                @endphp
                <div class="layer-item" id="li-{{ $layer->id }}"
                     @if(!$canRender) style="opacity:.5;" title="Couche non encore disponible pour visualisation" @endif>
                    <input type="checkbox"
                           id="chk-{{ $layer->id }}"
                           data-layer-id="{{ $layer->id }}"
                           data-render-mode="{{ $renderMode }}"
                           data-wms-url="{{ $layer->on_geoserver ? $layer->wmsUrl : ($layer->source_type === 'wms' ? $layer->source_url : '') }}"
                           data-layer-name="{{ $layer->fullLayerName }}"
                           data-layer-title="{{ $layer->name }}"
                           data-source-url="{{ $layer->source_url }}"
                           data-geom-type="{{ $layer->geometry_type }}"
                           @if($layer->bbox_min_x !== null)
                           data-bbox="{{ $layer->bbox_min_x }},{{ $layer->bbox_min_y }},{{ $layer->bbox_max_x }},{{ $layer->bbox_max_y }}"
                           @endif
                           @if(!$canRender) disabled @endif
                           onchange="toggleLayer(this)">
                    <label for="chk-{{ $layer->id }}" class="layer-item-name" style="cursor:pointer;margin:0;">
                        <span style="font-weight:500;">{{ $layer->name }}</span>
                        @if($layer->organisation)
                        <br><span style="font-size:10.5px;color:#9ca3af;">{{ $layer->organisation->acronym ?? $layer->organisation->name }}</span>
                        @endif
                    </label>
                    @if($renderMode === 'wms')
                    <span class="badge bg-success" style="font-size:9px;" title="WMS GeoServer">WMS</span>
                    @elseif($renderMode === 'bbox')
                    <span class="badge bg-light text-muted border" style="font-size:9px;" title="Aperçu d'emprise">BBox</span>
                    @elseif($renderMode === 'none')
                    <span class="badge bg-light text-muted border" style="font-size:9px;" title="Non disponible">—</span>
                    @endif
                </div>
                <div class="layer-opacity-wrap" id="opacity-{{ $layer->id }}" style="display:none;">
                    <input type="range" min="0" max="1" step="0.05" value="0.7"
                           data-layer-id="{{ $layer->id }}"
                           onchange="setLayerOpacity(this)"
                           oninput="setLayerOpacity(this)">
                    <span class="layer-opacity-label" id="opacitylabel-{{ $layer->id }}">70%</span>
                </div>
                @endforeach
                @empty
                <div class="text-center text-muted py-4" style="font-size:12px;">
                    <i class="bi bi-layers fs-3 d-block mb-2 opacity-25"></i>
                    Aucune couche publiée
                </div>
                @endforelse
            </div>
        </div>

        {{-- Popup d'identification --}}
        <div id="map-popup">
            <span id="map-popup-close" onclick="closePopup()"><i class="bi bi-x-lg"></i></span>
            <div id="map-popup-content"></div>
        </div>

        {{-- Sélecteur de fond de carte --}}
        <div id="basemap-selector">
            <button class="basemap-btn active" onclick="setBasemap('osm', this)">OSM</button>
            <button class="basemap-btn" onclick="setBasemap('topo', this)">Topo</button>
            <button class="basemap-btn" onclick="setBasemap('satellite', this)">Satellite</button>
            <button class="basemap-btn" onclick="setBasemap('none', this)">Vide</button>
        </div>

        {{-- Coordonnées curseur --}}
        <div id="map-coords">Déplacez le curseur sur la carte…</div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/ol@v9.2.4/dist/ol.js"></script>
    <script>
    // ── Configuration depuis PHP ─────────────────────────────────────────────
    const SIG = {
        center:    [{{ $mapConfig['center']['lng'] }}, {{ $mapConfig['center']['lat'] }}],
        zoom:      {{ $mapConfig['zoom'] }},
        bbox:      {
            minLon: {{ $mapConfig['bbox']['min_lon'] }},
            minLat: {{ $mapConfig['bbox']['min_lat'] }},
            maxLon: {{ $mapConfig['bbox']['max_lon'] }},
            maxLat: {{ $mapConfig['bbox']['max_lat'] }},
        },
        geoserver: '{{ $mapConfig['geoserver'] }}',
        workspace: '{{ $mapConfig['workspace'] }}',
    };

    // ── Fonds de carte ───────────────────────────────────────────────────────
    const basemaps = {
        osm: new ol.layer.Tile({
            source: new ol.source.OSM(),
        }),
        topo: new ol.layer.Tile({
            source: new ol.source.XYZ({
                url: 'https://{a-c}.tile.opentopomap.org/{z}/{x}/{y}.png',
                attributions: '© OpenTopoMap',
            }),
        }),
        satellite: new ol.layer.Tile({
            source: new ol.source.XYZ({
                url: 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
                attributions: '© Esri',
            }),
        }),
        none: new ol.layer.Tile({ source: null }),
    };

    let currentBasemap = 'osm';
    basemaps.osm.setVisible(true);
    basemaps.topo.setVisible(false);
    basemaps.satellite.setVisible(false);
    basemaps.none.setVisible(false);

    // ── Initialisation de la carte ───────────────────────────────────────────
    const initialExtent = ol.proj.transformExtent(
        [SIG.bbox.minLon, SIG.bbox.minLat, SIG.bbox.maxLon, SIG.bbox.maxLat],
        'EPSG:4326', 'EPSG:3857'
    );

    const map = new ol.Map({
        target: 'map',
        layers: [
            basemaps.osm,
            basemaps.topo,
            basemaps.satellite,
            basemaps.none,
        ],
        view: new ol.View({
            center: ol.proj.fromLonLat(SIG.center),
            zoom: SIG.zoom,
            minZoom: 3,
            maxZoom: 18,
        }),
        controls: ol.control.defaults.defaults({ zoom: false }),
    });

    // ── Registre des couches ─────────────────────────────────────────────────
    const olLayers = {}; // layerId → ol.layer.*

    // Palette de couleurs pour les bbox
    const BBOX_PALETTE = [
        '#1A3A5C','#2B5EA7','#e74c3c','#27ae60','#f39c12',
        '#8e44ad','#16a085','#d35400','#2980b9','#c0392b',
    ];
    let paletteIdx = 0;

    function buildLayer(checkbox) {
        const id         = checkbox.dataset.layerId;
        const mode       = checkbox.dataset.renderMode;
        const wmsUrl     = checkbox.dataset.wmsUrl;
        const layerName  = checkbox.dataset.layerName;
        const sourceUrl  = checkbox.dataset.sourceUrl;
        const bboxStr    = checkbox.dataset.bbox;

        switch (mode) {

            // ── WMS GeoServer ──────────────────────────────────────────────
            case 'wms':
            case 'wms-ext': {
                const url = (mode === 'wms') ? wmsUrl : sourceUrl;
                return new ol.layer.Tile({
                    source: new ol.source.TileWMS({
                        url,
                        params: { LAYERS: layerName, TILED: true, FORMAT: 'image/png', TRANSPARENT: true },
                        serverType: 'geoserver',
                        crossOrigin: 'anonymous',
                    }),
                    opacity: 0.85,
                });
            }

            // ── WFS vecteur externe ────────────────────────────────────────
            case 'wfs': {
                const wfsUrl = sourceUrl + '?service=WFS&version=2.0.0&request=GetFeature'
                    + `&typeNames=${layerName}&outputFormat=application/json`;
                return new ol.layer.Vector({
                    source: new ol.source.Vector({
                        url: wfsUrl,
                        format: new ol.format.GeoJSON(),
                    }),
                    style: makeBboxStyle(BBOX_PALETTE[paletteIdx++ % BBOX_PALETTE.length]),
                    opacity: 0.85,
                });
            }

            // ── XYZ tuiles ────────────────────────────────────────────────
            case 'xyz': {
                return new ol.layer.Tile({
                    source: new ol.source.XYZ({ url: sourceUrl }),
                    opacity: 0.85,
                });
            }

            // ── BBox emprise (fallback visuel) ─────────────────────────────
            case 'bbox': {
                if (!bboxStr) return null;
                const [minX, minY, maxX, maxY] = bboxStr.split(',').map(Number);
                const color = BBOX_PALETTE[paletteIdx++ % BBOX_PALETTE.length];
                const extent = ol.proj.transformExtent([minX, minY, maxX, maxY], 'EPSG:4326', 'EPSG:3857');
                const poly = new ol.geom.Polygon([[
                    [extent[0], extent[1]], [extent[2], extent[1]],
                    [extent[2], extent[3]], [extent[0], extent[3]],
                    [extent[0], extent[1]],
                ]]);
                const feature = new ol.Feature({ geometry: poly, name: checkbox.dataset.layerTitle });
                feature.setId('bbox-' + id);

                const lyr = new ol.layer.Vector({
                    source: new ol.source.Vector({ features: [feature] }),
                    style: makeBboxStyle(color),
                    opacity: 0.7,
                });
                // Stocker l'extent pour zoom automatique
                lyr._extent = extent;
                lyr._color  = color;
                return lyr;
            }

            default:
                return null;
        }
    }

    function makeBboxStyle(color) {
        return new ol.style.Style({
            stroke: new ol.style.Stroke({ color, width: 2 }),
            fill:   new ol.style.Fill({ color: color + '22' }), // ~13% opacity
        });
    }

    function toggleLayer(checkbox) {
        const id          = checkbox.dataset.layerId;
        const mode        = checkbox.dataset.renderMode;
        const opacityWrap = document.getElementById('opacity-' + id);

        if (checkbox.checked) {
            if (!olLayers[id]) {
                const lyr = buildLayer(checkbox);
                if (!lyr) {
                    checkbox.checked = false;
                    return;
                }
                olLayers[id] = lyr;
                map.addLayer(lyr);

                // Zoom automatique sur l'emprise de la couche (bbox mode)
                if (mode === 'bbox' && lyr._extent) {
                    map.getView().fit(lyr._extent, {
                        padding: [40, 320, 40, 60],
                        duration: 600,
                        maxZoom: 10,
                    });
                }
            } else {
                olLayers[id].setVisible(true);
            }
            if (opacityWrap) opacityWrap.style.display = 'flex';
        } else {
            if (olLayers[id]) olLayers[id].setVisible(false);
            if (opacityWrap) opacityWrap.style.display = 'none';
        }
    }

    function setLayerOpacity(input) {
        const id  = input.dataset.layerId;
        const val = parseFloat(input.value);
        if (olLayers[id]) olLayers[id].setOpacity(val);
        const label = document.getElementById('opacitylabel-' + id);
        if (label) label.textContent = Math.round(val * 100) + '%';
    }

    // ── Fonds de carte ───────────────────────────────────────────────────────
    function setBasemap(name, btn) {
        Object.keys(basemaps).forEach(k => basemaps[k].setVisible(k === name));
        currentBasemap = name;
        document.querySelectorAll('.basemap-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
    }

    // ── Panneau couches toggle ───────────────────────────────────────────────
    function toggleLayerPanel() {
        const panel   = document.getElementById('layer-panel');
        const chevron = document.getElementById('layer-panel-chevron');
        const title   = document.getElementById('layer-panel-title');
        const body    = document.getElementById('layer-panel-body');
        panel.classList.toggle('collapsed');
        const collapsed = panel.classList.contains('collapsed');
        chevron.style.transform = collapsed ? 'rotate(0deg)' : 'rotate(180deg)';
        title.style.display = collapsed ? 'none' : '';
        body.style.display  = collapsed ? 'none' : '';
    }

    // ── Toolbar — Zoom ───────────────────────────────────────────────────────
    document.getElementById('btn-zoom-in').addEventListener('click', () => {
        const view = map.getView();
        view.animate({ zoom: view.getZoom() + 1, duration: 200 });
    });
    document.getElementById('btn-zoom-out').addEventListener('click', () => {
        const view = map.getView();
        view.animate({ zoom: view.getZoom() - 1, duration: 200 });
    });
    document.getElementById('btn-home').addEventListener('click', () => {
        map.getView().fit(initialExtent, { duration: 600, padding: [20, 300, 20, 50] });
    });

    // ── Plein écran ──────────────────────────────────────────────────────────
    document.getElementById('btn-fullscreen').addEventListener('click', () => {
        const wrap = document.getElementById('map-wrap');
        if (!document.fullscreenElement) {
            wrap.requestFullscreen && wrap.requestFullscreen();
        } else {
            document.exitFullscreen && document.exitFullscreen();
        }
    });

    // ── Coordonnées curseur ──────────────────────────────────────────────────
    const coordsEl = document.getElementById('map-coords');
    map.on('pointermove', (evt) => {
        const ll = ol.proj.toLonLat(evt.coordinate);
        coordsEl.textContent = `Lon: ${ll[0].toFixed(5)}  Lat: ${ll[1].toFixed(5)}`;
    });

    // ── Mode identification ──────────────────────────────────────────────────
    let infoMode = false;
    const btnInfo = document.getElementById('btn-info');
    btnInfo.addEventListener('click', () => {
        infoMode = !infoMode;
        btnInfo.classList.toggle('active', infoMode);
        map.getTargetElement().style.cursor = infoMode ? 'crosshair' : '';
    });

    const popup    = document.getElementById('map-popup');
    const popupCt  = document.getElementById('map-popup-content');
    const mapWrap  = document.getElementById('map-wrap');

    map.on('singleclick', (evt) => {
        if (!infoMode) return;

        const checkedBoxes = Array.from(
            document.querySelectorAll('#layer-panel-body input[type=checkbox]:checked')
        );

        if (checkedBoxes.length === 0) {
            showPopup(evt.pixel, '<em style="color:#9ca3af;">Activez une couche d\'abord.</em>');
            return;
        }

        // Prefer WMS layers for GetFeatureInfo; fall back to bbox info
        const wmsChk = checkedBoxes.find(chk => {
            const mode = chk.dataset.renderMode;
            const id   = chk.dataset.layerId;
            return (mode === 'wms' || mode === 'wms-ext') && olLayers[id]?.getVisible();
        });

        if (wmsChk) {
            const layer  = olLayers[wmsChk.dataset.layerId];
            const source = layer.getSource();
            const viewRes = map.getView().getResolution();
            const url = source.getFeatureInfoUrl(
                evt.coordinate, viewRes, 'EPSG:3857',
                { 'INFO_FORMAT': 'application/json', 'FEATURE_COUNT': 5 }
            );
            if (!url) return;

            showPopup(evt.pixel, '<span style="color:#9ca3af;font-size:11px;"><i class="bi bi-arrow-clockwise"></i> Chargement…</span>');

            fetch(url, { headers: { Accept: 'application/json' } })
                .then(r => r.json())
                .then(data => {
                    if (!data.features?.length) {
                        popupCt.innerHTML = '<em style="color:#9ca3af;">Aucun résultat ici.</em>';
                        return;
                    }
                    const props = data.features[0].properties;
                    let html = `<div style="font-weight:600;color:#1a3a5c;margin-bottom:6px;">${wmsChk.dataset.layerTitle}</div>`;
                    html += '<table style="width:100%;border-collapse:collapse;">';
                    Object.entries(props).forEach(([k, v]) => {
                        if (v === null || v === '') return;
                        html += `<tr><td style="color:#6b7280;padding:2px 0;vertical-align:top;white-space:nowrap;padding-right:8px;">${k}</td><td style="word-break:break-word;">${v}</td></tr>`;
                    });
                    html += '</table>';
                    popupCt.innerHTML = html;
                })
                .catch(() => { popupCt.innerHTML = '<em style="color:#dc3545;">Erreur de récupération.</em>'; });
            return;
        }

        // BBox layers: show layer info in popup
        const bboxChk = checkedBoxes.find(chk => chk.dataset.renderMode === 'bbox');
        if (bboxChk) {
            const [minX, minY, maxX, maxY] = (bboxChk.dataset.bbox || '').split(',').map(Number);
            showPopup(evt.pixel,
                `<div style="font-weight:600;color:#1a3a5c;margin-bottom:6px;">
                    <i class="bi bi-bounding-box me-1"></i>${bboxChk.dataset.layerTitle}
                 </div>
                 <div style="font-size:11px;color:#6b7280;margin-top:4px;">
                    <div>Emprise WGS 84</div>
                    <div style="font-family:monospace;">[${minX}, ${minY}] → [${maxX}, ${maxY}]</div>
                    <div class="mt-1 p-1 rounded" style="background:#fff8e1;color:#856404;font-size:10px;">
                        <i class="bi bi-info-circle me-1"></i>
                        Couche non encore publiée sur GeoServer.<br>
                        L'emprise géographique est affichée à titre indicatif.
                    </div>
                 </div>`
            );
        }
    });

    function showPopup(pixel, html) {
        const wrap = document.getElementById('map-wrap');
        const rect = wrap.getBoundingClientRect();
        popupCt.innerHTML = html;
        popup.style.display = 'block';
        // Positionner par rapport au conteneur
        let left = pixel[0] + 10;
        let top  = pixel[1] - 10;
        popup.style.left = left + 'px';
        popup.style.top  = top  + 'px';
    }

    function closePopup() {
        popup.style.display = 'none';
    }

    // ── Mode mesure (distance) ───────────────────────────────────────────────
    let measureMode   = false;
    let measureSource = new ol.source.Vector();
    let measureLayer  = new ol.layer.Vector({
        source: measureSource,
        style: new ol.style.Style({
            fill:   new ol.style.Fill({ color: 'rgba(37,99,235,.15)' }),
            stroke: new ol.style.Stroke({ color: '#2563eb', width: 2 }),
            image:  new ol.style.Circle({ radius: 5, fill: new ol.style.Fill({ color: '#2563eb' }) }),
        }),
    });
    map.addLayer(measureLayer);

    let measureDraw = null;
    const btnMeasure = document.getElementById('btn-measure');
    btnMeasure.addEventListener('click', () => {
        measureMode = !measureMode;
        btnMeasure.classList.toggle('active', measureMode);

        if (measureMode) {
            infoMode = false;
            btnInfo.classList.remove('active');
            map.getTargetElement().style.cursor = 'crosshair';

            measureDraw = new ol.interaction.Draw({
                source: measureSource,
                type: 'LineString',
            });
            map.addInteraction(measureDraw);

            measureDraw.on('drawend', (e) => {
                const line = e.feature.getGeometry();
                const length = ol.sphere.getLength(line);
                const dist = length > 1000
                    ? (length / 1000).toFixed(2) + ' km'
                    : length.toFixed(0) + ' m';
                alert('Distance : ' + dist);
            });
        } else {
            if (measureDraw) map.removeInteraction(measureDraw);
            measureSource.clear();
            map.getTargetElement().style.cursor = '';
        }
    });

    // ── Vue initiale sur la CEEAC ────────────────────────────────────────────
    map.getView().fit(initialExtent, { padding: [20, 300, 40, 50] });
    </script>
    @endpush
</x-app-layout>
