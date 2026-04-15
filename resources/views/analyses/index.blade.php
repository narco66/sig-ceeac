@php
    $title = 'Analyses & Statistiques';
    $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Analyses'],
    ];

    $statusColors = [
        'draft'        => '#6c757d',
        'submitted'    => '#0dcaf0',
        'under_review' => '#fd7e14',
        'validated'    => '#198754',
        'rejected'     => '#dc3545',
        'published'    => '#1A3A5C',
        'archived'     => '#adb5bd',
        'active'       => '#198754',
        'completed'    => '#0d6efd',
        'cancelled'    => '#dc3545',
    ];
@endphp

<x-app-layout>
    <div class="sig-page-header d-flex align-items-start justify-content-between flex-wrap gap-3">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-bar-chart-line me-2 text-ceeac"></i>Analyses & Statistiques
            </h1>
            <p class="sig-page-subtitle">Vue d'ensemble des données SIG · {{ now()->isoFormat('dddd D MMMM YYYY') }}</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('rapports.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-file-earmark-pdf me-1"></i>Générer des rapports PDF
            </a>
        </div>
    </div>

    {{-- KPIs globaux --}}
    <div class="row g-3 mb-4">
        @php
        $kpiItems = [
            ['icon' => 'bi-layers', 'label' => 'Couches SIG', 'value' => $kpis['layers_total'], 'sub' => $kpis['layers_published'] . ' publiées', 'color' => 'ceeac-blue'],
            ['icon' => 'bi-database', 'label' => 'Datasets', 'value' => $kpis['datasets_total'], 'sub' => '', 'color' => 'success'],
            ['icon' => 'bi-file-earmark-text', 'label' => 'Documents', 'value' => $kpis['documents_total'], 'sub' => '', 'color' => 'warning'],
            ['icon' => 'bi-kanban', 'label' => 'Projets actifs', 'value' => $kpis['projects_active'], 'sub' => '', 'color' => 'info'],
            ['icon' => 'bi-building', 'label' => 'Organisations', 'value' => $kpis['organisations'], 'sub' => '', 'color' => 'secondary'],
        ];
        @endphp
        @foreach($kpiItems as $kpi)
        <div class="col-6 col-md-4 col-xl-2">
            <div class="sig-card h-100 text-center py-3">
                <i class="bi {{ $kpi['icon'] }} fs-2 text-ceeac mb-1"></i>
                <div class="fw-bold fs-4 text-ceeac-dark">{{ number_format($kpi['value']) }}</div>
                <div style="font-size:11px;color:#6c757d;font-weight:600;text-transform:uppercase;letter-spacing:.4px;">{{ $kpi['label'] }}</div>
                @if($kpi['sub'])
                <div style="font-size:11px;color:#198754;" class="mt-1">{{ $kpi['sub'] }}</div>
                @endif
            </div>
        </div>
        @endforeach
        {{-- Export rapide --}}
        <div class="col-6 col-md-4 col-xl-2">
            <div class="sig-card h-100 d-flex flex-column align-items-center justify-content-center gap-2 py-3 text-center">
                <i class="bi bi-cloud-download fs-2 text-ceeac mb-1"></i>
                <div style="font-size:11px;color:#6c757d;font-weight:600;text-transform:uppercase;letter-spacing:.4px;">Exports Excel</div>
                <div class="d-flex flex-column gap-1 w-100 px-2">
                    <a href="{{ route('analyses.export.layers') }}" class="btn btn-outline-secondary btn-sm" style="font-size:10px;">
                        <i class="bi bi-download me-1"></i>Couches
                    </a>
                    <a href="{{ route('analyses.export.datasets') }}" class="btn btn-outline-secondary btn-sm" style="font-size:10px;">
                        <i class="bi bi-download me-1"></i>Datasets
                    </a>
                    <a href="{{ route('analyses.export.documents') }}" class="btn btn-outline-secondary btn-sm" style="font-size:10px;">
                        <i class="bi bi-download me-1"></i>Documents
                    </a>
                    <a href="{{ route('analyses.export.projects') }}" class="btn btn-outline-secondary btn-sm" style="font-size:10px;">
                        <i class="bi bi-download me-1"></i>Projets
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Activité mensuelle --}}
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="sig-card">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-graph-up me-2 text-ceeac"></i>Activité mensuelle — 12 derniers mois</h6>
                </div>
                <div class="sig-card-body">
                    <canvas id="activityChart" height="80"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Couches SIG --}}
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="sig-card h-100">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-layers me-2 text-ceeac"></i>Couches par statut</h6>
                </div>
                <div class="sig-card-body d-flex align-items-center justify-content-center" style="min-height:220px;">
                    <canvas id="layersStatusChart" style="max-width:260px;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="sig-card h-100">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-geo me-2 text-ceeac"></i>Couches par géométrie</h6>
                </div>
                <div class="sig-card-body d-flex align-items-center justify-content-center" style="min-height:220px;">
                    <canvas id="layersGeomChart" style="max-width:260px;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="sig-card h-100">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-tag me-2 text-ceeac"></i>Couches par catégorie</h6>
                </div>
                <div class="sig-card-body" style="min-height:220px;">
                    <canvas id="layersCatChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Datasets & Documents --}}
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="sig-card h-100">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-database me-2 text-ceeac"></i>Datasets par statut</h6>
                </div>
                <div class="sig-card-body d-flex align-items-center justify-content-center" style="min-height:200px;">
                    <canvas id="datasetsStatusChart" style="max-width:220px;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="sig-card h-100">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-filetype-raw me-2 text-ceeac"></i>Datasets par format</h6>
                </div>
                <div class="sig-card-body" style="min-height:200px;">
                    <canvas id="datasetsFormatChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="sig-card h-100">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-file-earmark me-2 text-ceeac"></i>Documents par statut</h6>
                </div>
                <div class="sig-card-body d-flex align-items-center justify-content-center" style="min-height:200px;">
                    <canvas id="docsStatusChart" style="max-width:220px;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="sig-card h-100">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-file-earmark-text me-2 text-ceeac"></i>Documents par type</h6>
                </div>
                <div class="sig-card-body" style="min-height:200px;">
                    <canvas id="docsTypeChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Top documents téléchargés --}}
    @if($topDownloaded->isNotEmpty())
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="sig-card">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-cloud-download me-2 text-ceeac"></i>Top 10 documents les plus téléchargés</h6>
                </div>
                <div class="sig-card-body p-0">
                    <table class="table table-hover mb-0" style="font-size:13px;">
                        <thead class="table-light">
                            <tr>
                                <th style="padding-left:1.5rem;">#</th>
                                <th>Titre</th>
                                <th>Type</th>
                                <th class="text-end" style="padding-right:1.5rem;">Téléchargements</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topDownloaded as $i => $doc)
                            <tr>
                                <td style="padding-left:1.5rem;" class="text-muted">{{ $i + 1 }}</td>
                                <td>
                                    <a href="{{ route('documents.show', $doc) }}" class="text-decoration-none fw-medium">
                                        {{ Str::limit($doc->title, 70) }}
                                    </a>
                                </td>
                                <td><span class="badge bg-light text-dark border" style="font-size:10px;">{{ $doc->type ?? '—' }}</span></td>
                                <td class="text-end fw-semibold text-ceeac" style="padding-right:1.5rem;">
                                    {{ number_format($doc->download_count ?? 0) }}
                                    <i class="bi bi-cloud-download ms-1 text-muted" style="font-size:11px;"></i>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Projets par statut --}}
    <div class="row g-4 mb-2">
        <div class="col-md-5">
            <div class="sig-card">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-kanban me-2 text-ceeac"></i>Projets par statut</h6>
                </div>
                <div class="sig-card-body p-0">
                    @foreach($projectsByStatus as $status => $count)
                    <div class="d-flex align-items-center px-4 py-2 border-bottom gap-3" style="font-size:13px;">
                        <div style="width:10px;height:10px;border-radius:50%;background:{{ $statusColors[$status] ?? '#adb5bd' }};flex-shrink:0;"></div>
                        <div class="flex-grow-1 text-capitalize">{{ str_replace('_', ' ', $status) }}</div>
                        <div class="fw-semibold">{{ $count }}</div>
                        <div class="flex-grow-1" style="max-width:120px;">
                            <div class="progress" style="height:5px;">
                                <div class="progress-bar" style="width:{{ $projectsByStatus->sum() > 0 ? round($count / $projectsByStatus->sum() * 100) : 0 }}%;background:{{ $statusColors[$status] ?? '#adb5bd' }};"></div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function () {
    const BLUE_PALETTE = [
        '#1A3A5C','#2B5EA7','#3A7FBD','#4FA3D1','#6DC0E3','#9DD4ED',
        '#C8E9F7','#fd7e14','#198754','#dc3545','#6c757d','#0dcaf0',
    ];

    function doughnut(id, labels, data) {
        const ctx = document.getElementById(id);
        if (!ctx) return;
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels,
                datasets: [{ data, backgroundColor: BLUE_PALETTE, borderWidth: 2, borderColor: '#fff' }],
            },
            options: {
                plugins: { legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 8 } } },
                cutout: '60%',
            },
        });
    }

    function bar(id, labels, data, horizontal = false) {
        const ctx = document.getElementById(id);
        if (!ctx) return;
        new Chart(ctx, {
            type: horizontal ? 'bar' : 'bar',
            data: {
                labels,
                datasets: [{ data, backgroundColor: BLUE_PALETTE, borderRadius: 4 }],
            },
            options: {
                indexAxis: horizontal ? 'y' : 'x',
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: !horizontal }, ticks: { font: { size: 10 } } },
                    y: { grid: { display: horizontal }, ticks: { font: { size: 10 } } },
                },
            },
        });
    }

    // Activité mensuelle
    new Chart(document.getElementById('activityChart'), {
        type: 'line',
        data: {
            labels: @json($monthLabels),
            datasets: [
                {
                    label: 'Couches SIG',
                    data: @json($monthlyLayersData),
                    borderColor: '#1A3A5C',
                    backgroundColor: 'rgba(26,58,92,.1)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                },
                {
                    label: 'Datasets',
                    data: @json($monthlyDatasetsData),
                    borderColor: '#fd7e14',
                    backgroundColor: 'rgba(253,126,20,.08)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                },
            ],
        },
        options: {
            plugins: { legend: { position: 'top', labels: { font: { size: 12 } } } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 11 } } },
                x: { ticks: { font: { size: 11 } } },
            },
        },
    });

    // Couches
    doughnut('layersStatusChart',
        @json($layersByStatus->keys()),
        @json($layersByStatus->values())
    );
    doughnut('layersGeomChart',
        @json($layersByGeometry->keys()),
        @json($layersByGeometry->values())
    );
    bar('layersCatChart',
        @json($layersByCategory->keys()),
        @json($layersByCategory->values()),
        true
    );

    // Datasets
    doughnut('datasetsStatusChart',
        @json($datasetsByStatus->keys()),
        @json($datasetsByStatus->values())
    );
    bar('datasetsFormatChart',
        @json($datasetsByFormat->keys()),
        @json($datasetsByFormat->values()),
        true
    );

    // Documents
    doughnut('docsStatusChart',
        @json($documentsByStatus->keys()),
        @json($documentsByStatus->values())
    );
    bar('docsTypeChart',
        @json($documentsByType->keys()),
        @json($documentsByType->values()),
        true
    );
})();
</script>
@endpush
</x-app-layout>
