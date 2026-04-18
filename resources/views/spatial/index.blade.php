<x-app-layout>
@php
    $title = 'Analyse Spatiale';
    $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Analyse Spatiale'],
    ];
@endphp

    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-bounding-box me-2 text-ceeac"></i>Analyse Spatiale
            </h1>
            <p class="sig-page-subtitle">Couverture géographique, distribution des géométries et statistiques spatiales</p>
        </div>
        <a href="{{ route('analyses.index') }}" class="btn-ceeac-outline">
            <i class="bi bi-bar-chart-line"></i> Statistiques générales
        </a>
    </div>

    {{-- KPIs --}}
    <div class="row g-3 mb-4">
        @php
        $kpiList = [
            ['icon' => 'bi-layers-fill',       'label' => 'Couches publiées',   'value' => $kpis['total_published'],   'color' => 'sig-stat-icon-blue'],
            ['icon' => 'bi-bounding-box',       'label' => 'Avec BBox',          'value' => $kpis['with_bbox'],         'color' => 'sig-stat-icon-green'],
            ['icon' => 'bi-file-earmark-fill',  'label' => 'Avec fichier',       'value' => $kpis['with_file'],         'color' => 'sig-stat-icon-teal'],
            ['icon' => 'bi-cloud-check-fill',   'label' => 'Sur GeoServer',      'value' => $kpis['on_geoserver'],      'color' => 'sig-stat-icon-purple'],
            ['icon' => 'bi-flag-fill',          'label' => 'Pays couverts',      'value' => $kpis['countries_covered'], 'color' => 'sig-stat-icon-gold'],
            ['icon' => 'bi-exclamation-circle', 'label' => 'Sans pays assigné',  'value' => $kpis['no_country'],        'color' => $kpis['no_country'] > 0 ? 'sig-stat-icon-red' : 'sig-stat-icon-green'],
        ];
        @endphp
        @foreach($kpiList as $k)
        <div class="col-6 col-md-4 col-xl-2">
            <div class="sig-stat-card">
                <div class="sig-stat-icon {{ $k['color'] }}">
                    <i class="bi {{ $k['icon'] }}"></i>
                </div>
                <div class="sig-stat-info">
                    <div class="sig-stat-value">{{ number_format($k['value']) }}</div>
                    <div class="sig-stat-label">{{ $k['label'] }}</div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row g-4 mb-4">

        {{-- Carte BBox des couches --}}
        <div class="col-lg-8">
            <div class="sig-card h-100">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-map me-2 text-ceeac"></i>Emprise spatiale des couches publiées</h6>
                    <div class="d-flex gap-2 align-items-center">
                        <select id="country-filter" class="form-select form-select-sm" style="width:160px;">
                            <option value="">Tous les pays</option>
                            @foreach($countries as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div id="spatial-map" style="height:400px;border-radius:0 0 10px 10px;"></div>
            </div>
        </div>

        {{-- Couverture par pays --}}
        <div class="col-lg-4">
            <div class="sig-card h-100">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-flag me-2 text-ceeac"></i>Couches par pays membre</h6>
                </div>
                <div class="sig-card-body p-0" style="max-height:430px;overflow-y:auto;">
                    @if($coverageByCountry->isEmpty())
                    <div class="text-center text-muted py-4" style="font-size:13px;">
                        <i class="bi bi-globe fs-2 d-block mb-2 opacity-25"></i>
                        Aucune couche avec pays assigné
                    </div>
                    @else
                    @php $max = $coverageByCountry->max('layer_count'); @endphp
                    @foreach($coverageByCountry as $row)
                    <div class="d-flex align-items-center gap-3 px-3 py-2 border-bottom" style="font-size:13px;">
                        <img src="https://flagcdn.com/20x15/{{ strtolower($row->iso2) }}.png"
                             width="20" height="15" style="border-radius:2px;flex-shrink:0;"
                             onerror="this.style.display='none'" alt="">
                        <div class="flex-grow-1 overflow-hidden">
                            <div class="fw-semibold" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                {{ $row->name }}
                            </div>
                            <div class="progress mt-1" style="height:4px;">
                                <div class="progress-bar" style="width:{{ $max > 0 ? round($row->layer_count / $max * 100) : 0 }}%;background:var(--ceeac-blue);"></div>
                            </div>
                        </div>
                        <span class="fw-bold text-ceeac flex-shrink-0">{{ $row->layer_count }}</span>
                    </div>
                    @endforeach
                    @endif
                </div>
            </div>
        </div>

    </div>

    <div class="row g-4 mb-4">

        {{-- Distribution géométries --}}
        <div class="col-md-4">
            <div class="sig-card h-100">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-vector-pen me-2 text-ceeac"></i>Types de géométrie</h6>
                </div>
                <div class="sig-card-body d-flex align-items-center justify-content-center" style="min-height:240px;">
                    <canvas id="geomChart" style="max-width:260px;"></canvas>
                </div>
            </div>
        </div>

        {{-- Distribution SRID --}}
        <div class="col-md-4">
            <div class="sig-card h-100">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-crosshair me-2 text-ceeac"></i>Systèmes de coordonnées</h6>
                </div>
                <div class="sig-card-body p-0" style="min-height:240px;">
                    @foreach($sridDistribution as $row)
                    <div class="d-flex align-items-center gap-3 px-3 py-2 border-bottom" style="font-size:13px;">
                        <code class="text-ceeac" style="font-size:12px;min-width:55px;">EPSG:{{ $row->srid }}</code>
                        <div class="flex-grow-1">
                            <div class="progress" style="height:6px;">
                                <div class="progress-bar" style="width:{{ $sridDistribution->max('total') > 0 ? round($row->total / $sridDistribution->max('total') * 100) : 0 }}%;background:var(--ceeac-blue);"></div>
                            </div>
                        </div>
                        <span class="fw-semibold text-muted" style="font-size:12px;">{{ $row->total }}</span>
                    </div>
                    @endforeach
                    @if($sridDistribution->isEmpty())
                    <div class="text-center text-muted py-4" style="font-size:13px;">Aucun SRID renseigné</div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Stats bbox globales --}}
        <div class="col-md-4">
            <div class="sig-card h-100">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-bounding-box-circles me-2 text-ceeac"></i>Étendue globale</h6>
                </div>
                <div class="sig-card-body">
                    @if($bboxStats && $bboxStats->layers_with_bbox > 0)
                    <div class="d-flex flex-column gap-3" style="font-size:13px;">
                        <div class="d-flex justify-content-between border-bottom pb-2">
                            <span class="text-muted">Couches avec BBox</span>
                            <span class="fw-bold">{{ $bboxStats->layers_with_bbox }}</span>
                        </div>
                        <div class="d-flex justify-content-between border-bottom pb-2">
                            <span class="text-muted">Longitude (min → max)</span>
                            <span class="fw-semibold" style="font-family:monospace;font-size:12px;">
                                {{ round($bboxStats->global_min_x, 2) }} → {{ round($bboxStats->global_max_x, 2) }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between border-bottom pb-2">
                            <span class="text-muted">Latitude (min → max)</span>
                            <span class="fw-semibold" style="font-family:monospace;font-size:12px;">
                                {{ round($bboxStats->global_min_y, 2) }} → {{ round($bboxStats->global_max_y, 2) }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between border-bottom pb-2">
                            <span class="text-muted">Largeur moyenne</span>
                            <span>{{ round($bboxStats->avg_width_deg, 2) }}°</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Hauteur moyenne</span>
                            <span>{{ round($bboxStats->avg_height_deg, 2) }}°</span>
                        </div>
                    </div>
                    @else
                    <div class="text-center text-muted py-4" style="font-size:13px;">
                        <i class="bi bi-bounding-box fs-2 d-block mb-2 opacity-25"></i>
                        Aucune couche avec emprise renseignée
                    </div>
                    @endif
                </div>
            </div>
        </div>

    </div>

    {{-- Statistiques par catégorie --}}
    <div class="sig-card mb-4">
        <div class="sig-card-header">
            <h6 class="sig-card-title"><i class="bi bi-table me-2 text-ceeac"></i>Couverture des données par catégorie</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-sm mb-0" style="font-size:13px;">
                <thead class="table-light" style="font-size:11.5px;text-transform:uppercase;letter-spacing:.4px;color:#6b7280;">
                    <tr>
                        <th class="ps-4">Catégorie</th>
                        <th class="text-end">Couches</th>
                        <th class="text-end">Avec BBox</th>
                        <th class="text-end">Avec fichier</th>
                        <th class="text-end">Sur GeoServer</th>
                        <th class="pe-4">Complétude</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categoryStats as $row)
                    @php
                        $score = $row->total > 0
                            ? round((($row->with_bbox + $row->with_file + $row->on_geoserver) / ($row->total * 3)) * 100)
                            : 0;
                        $scoreColor = $score >= 70 ? 'success' : ($score >= 40 ? 'warning' : 'danger');
                    @endphp
                    <tr>
                        <td class="ps-4 fw-semibold">{{ $row->category }}</td>
                        <td class="text-end">{{ $row->total }}</td>
                        <td class="text-end">
                            <span class="{{ $row->with_bbox == $row->total ? 'text-success' : 'text-muted' }}">{{ $row->with_bbox }}</span>
                        </td>
                        <td class="text-end">
                            <span class="{{ $row->with_file == $row->total ? 'text-success' : 'text-muted' }}">{{ $row->with_file }}</span>
                        </td>
                        <td class="text-end">
                            <span class="{{ $row->on_geoserver == $row->total ? 'text-success' : 'text-muted' }}">{{ $row->on_geoserver }}</span>
                        </td>
                        <td class="pe-4" style="min-width:140px;">
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height:6px;">
                                    <div class="progress-bar bg-{{ $scoreColor }}" style="width:{{ $score }}%;"></div>
                                </div>
                                <span class="text-{{ $scoreColor }} fw-semibold" style="font-size:11px;min-width:32px;">{{ $score }}%</span>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Panel de couches filtré par pays (dynamique) --}}
    <div id="country-layers-panel" class="sig-card mb-4" style="display:none;">
        <div class="sig-card-header">
            <h6 class="sig-card-title" id="panel-title"><i class="bi bi-layers me-2 text-ceeac"></i>Couches du pays sélectionné</h6>
        </div>
        <div id="panel-body" class="sig-card-body p-0"></div>
    </div>

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ol@v9.2.4/ol.css">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/ol@v9.2.4/dist/ol.js"></script>
<script>
(function () {
    const PALETTE = ['#1A3A5C','#2B5EA7','#3A7FBD','#4FA3D1','#6DC0E3','#9DD4ED','#fd7e14','#198754','#dc3545'];

    // ── Doughnut : géométries ──────────────────────────────────────────────────
    @if($geomDistribution->isNotEmpty())
    new Chart(document.getElementById('geomChart'), {
        type: 'doughnut',
        data: {
            labels: @json($geomDistribution->pluck('geometry_type')),
            datasets: [{ data: @json($geomDistribution->pluck('total')), backgroundColor: PALETTE, borderWidth: 2, borderColor: '#fff' }],
        },
        options: {
            plugins: { legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 8 } } },
            cutout: '55%',
        },
    });
    @endif

    // ── Carte OpenLayers ──────────────────────────────────────────────────────
    const map = new ol.Map({
        target: 'spatial-map',
        layers: [new ol.layer.Tile({ source: new ol.source.OSM() })],
        view: new ol.View({ center: ol.proj.fromLonLat([18, 0]), zoom: 4 }),
    });

    const bboxSource = new ol.source.Vector();
    const bboxLayer = new ol.layer.Vector({
        source: bboxSource,
        style: new ol.style.Style({
            stroke: new ol.style.Stroke({ color: '#2B5EA7', width: 1.5 }),
            fill:   new ol.style.Fill({ color: 'rgba(43,94,167,0.06)' }),
        }),
    });
    map.addLayer(bboxLayer);

    // Ajouter les bbox des couches
    const layers = @json($layersForMap);
    layers.forEach(l => {
        if (!l.bbox_min_x) return;
        const extent = ol.proj.transformExtent(
            [l.bbox_min_x, l.bbox_min_y, l.bbox_max_x, l.bbox_max_y],
            'EPSG:4326', 'EPSG:3857'
        );
        const feat = new ol.Feature({
            geometry: new ol.geom.Polygon([[
                [extent[0], extent[1]], [extent[2], extent[1]],
                [extent[2], extent[3]], [extent[0], extent[3]],
                [extent[0], extent[1]],
            ]]),
            name: l.name,
            code: l.code,
        });
        bboxSource.addFeature(feat);
    });

    // Cadrer sur la CEEAC
    map.getView().fit(
        ol.proj.transformExtent([-18, -17, 28, 23], 'EPSG:4326', 'EPSG:3857'),
        { padding: [20, 20, 20, 20] }
    );

    // Tooltip au survol
    const tooltip = document.createElement('div');
    tooltip.className = 'sig-map-tooltip';
    tooltip.style.cssText = 'position:absolute;background:#1A3A5C;color:#fff;padding:4px 10px;border-radius:6px;font-size:12px;pointer-events:none;display:none;z-index:10;';
    document.getElementById('spatial-map').appendChild(tooltip);

    map.on('pointermove', function (evt) {
        const feat = map.forEachFeatureAtPixel(evt.pixel, f => f);
        if (feat) {
            tooltip.style.display = 'block';
            tooltip.style.left = (evt.originalEvent.offsetX + 12) + 'px';
            tooltip.style.top  = (evt.originalEvent.offsetY - 10) + 'px';
            tooltip.textContent = feat.get('name') + ' (' + feat.get('code') + ')';
        } else {
            tooltip.style.display = 'none';
        }
    });

    // ── Filtre par pays ───────────────────────────────────────────────────────
    document.getElementById('country-filter').addEventListener('change', function () {
        const countryId = this.value;
        const panel = document.getElementById('country-layers-panel');
        const panelBody = document.getElementById('panel-body');
        const panelTitle = document.getElementById('panel-title');

        if (!countryId) {
            panel.style.display = 'none';
            return;
        }

        panelBody.innerHTML = '<div class="p-4 text-center text-muted"><div class="spinner-border spinner-border-sm me-2"></div>Chargement…</div>';
        panel.style.display = 'block';

        fetch(`{{ route('spatial.coverage') }}?country_id=${countryId}`)
            .then(r => r.json())
            .then(resp => {
                const layers = resp.data;
                const sel = document.getElementById('country-filter');
                const name = sel.options[sel.selectedIndex].text;
                panelTitle.innerHTML = `<i class="bi bi-layers me-2 text-ceeac"></i>Couches couvrant : <strong>${name}</strong> (${layers.length})`;

                if (!layers.length) {
                    panelBody.innerHTML = '<div class="p-4 text-center text-muted" style="font-size:13px;">Aucune couche publiée associée à ce pays.</div>';
                    return;
                }

                let html = '<ul class="list-group list-group-flush">';
                layers.forEach(l => {
                    html += `<li class="list-group-item px-4 py-2 d-flex align-items-center gap-3" style="font-size:13px;">
                        <span class="badge bg-light text-dark border" style="font-family:monospace;font-size:10px;">${l.geometry_type || '?'}</span>
                        <div class="flex-grow-1">
                            <a href="${l.url}" class="fw-semibold text-decoration-none">${l.name}</a>
                            <span class="text-muted ms-2" style="font-size:11px;font-family:monospace;">${l.code}</span>
                        </div>
                        ${l.category ? `<span class="badge bg-light text-dark border" style="font-size:10px;">${l.category}</span>` : ''}
                    </li>`;
                });
                html += '</ul>';
                panelBody.innerHTML = html;
            })
            .catch(() => {
                panelBody.innerHTML = '<div class="p-4 text-danger">Erreur lors du chargement.</div>';
            });
    });
})();
</script>
@endpush
</x-app-layout>
