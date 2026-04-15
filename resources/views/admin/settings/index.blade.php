@php
    $title = 'Paramètres système';
    $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Administration'],
        ['label' => 'Paramètres'],
    ];
@endphp

<x-app-layout>
    <div class="sig-page-header d-flex align-items-start justify-content-between flex-wrap gap-3">
        <div>
            <h1 class="sig-page-title"><i class="bi bi-gear-fill me-2 text-ceeac"></i>Paramètres système</h1>
            <p class="sig-page-subtitle">Configuration de la plateforme SIG-CEEAC · PHP {{ $phpVersion }} · Laravel {{ $laravelVersion }}</p>
        </div>
        <form method="POST" action="{{ route('admin.settings.clear-cache') }}">
            @csrf
            <button type="submit" class="btn btn-outline-warning btn-sm"
                    onclick="return confirm('Vider tous les caches ?')">
                <i class="bi bi-arrow-clockwise me-1"></i>Vider les caches
            </button>
        </form>
    </div>

    {{-- Compteurs tables de référence --}}
    <div class="row g-3 mb-4">
        @php
        $refItems = [
            ['icon' => 'bi-tags', 'label' => 'Domaines thématiques', 'value' => $stats['thematic_domains'], 'route' => 'referentiels.thematiques.index'],
            ['icon' => 'bi-folder', 'label' => 'Catégories couches', 'value' => $stats['layer_categories'], 'route' => 'referentiels.categories.index'],
            ['icon' => 'bi-crosshair', 'label' => 'Systèmes de coordonnées', 'value' => $stats['crs_systems'], 'route' => 'referentiels.projections.index'],
            ['icon' => 'bi-shield-check', 'label' => 'Niveaux de sensibilité', 'value' => $stats['sensitivity_levels'], 'route' => null],
        ];
        @endphp
        @foreach($refItems as $item)
        <div class="col-md-3">
            <div class="sig-card h-100">
                <div class="sig-card-body d-flex align-items-center gap-3">
                    <i class="bi {{ $item['icon'] }} fs-2 text-ceeac"></i>
                    <div>
                        <div class="fw-bold fs-4 text-ceeac-dark">{{ $item['value'] }}</div>
                        <div style="font-size:11px;color:#6c757d;">{{ $item['label'] }}</div>
                        @if($item['route'])
                        <a href="{{ route($item['route']) }}" style="font-size:11px;">Gérer</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row g-4">
        {{-- Configuration application --}}
        <div class="col-md-6">
            <div class="sig-card mb-4">
                <div class="sig-card-header"><h6 class="sig-card-title"><i class="bi bi-app me-2 text-ceeac"></i>Application</h6></div>
                <div class="sig-card-body p-0">
                    @foreach([
                        ['Nom', $config['app']['name']],
                        ['Environnement', $config['app']['env']],
                        ['Mode debug', $config['app']['debug'] ? 'Activé ⚠️' : 'Désactivé ✓'],
                        ['Locale', $config['app']['locale']],
                        ['Fuseau horaire', $config['app']['timezone']],
                        ['Version PHP', $phpVersion],
                        ['Version Laravel', $laravelVersion],
                    ] as [$label, $value])
                    <div class="d-flex justify-content-between px-4 py-2 border-bottom gap-3" style="font-size:13px;">
                        <span class="text-muted">{{ $label }}</span>
                        <span class="fw-semibold">{{ $value }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="sig-card">
                <div class="sig-card-header"><h6 class="sig-card-title"><i class="bi bi-database me-2 text-ceeac"></i>Base de données & Cache</h6></div>
                <div class="sig-card-body p-0">
                    @foreach([
                        ['Driver DB', strtoupper($config['database']['driver'])],
                        ['Hôte DB', $config['database']['host'] . ':' . $config['database']['port']],
                        ['Base', $config['database']['database']],
                        ['Driver cache', strtoupper($config['cache']['driver'])],
                    ] as [$label, $value])
                    <div class="d-flex justify-content-between px-4 py-2 border-bottom gap-3" style="font-size:13px;">
                        <span class="text-muted">{{ $label }}</span>
                        <code style="font-size:12px;">{{ $value }}</code>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-md-6">
            {{-- GeoServer --}}
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-cloud-upload me-2 text-ceeac"></i>GeoServer</h6>
                    <a href="{{ route('admin.geoserver.index') }}" style="font-size:12px;">Gérer</a>
                </div>
                <div class="sig-card-body p-0">
                    @foreach([
                        ['URL', $config['geoserver']['url'] ?? '—'],
                        ['Workspace par défaut', $config['geoserver']['workspace'] ?? '—'],
                        ['Utilisateur', $config['geoserver']['user'] ?? '—'],
                    ] as [$label, $value])
                    <div class="d-flex justify-content-between px-4 py-2 border-bottom gap-3" style="font-size:13px;">
                        <span class="text-muted">{{ $label }}</span>
                        <code class="text-end text-truncate" style="font-size:11px;max-width:60%;">{{ $value }}</code>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- SIG --}}
            <div class="sig-card mb-4">
                <div class="sig-card-header"><h6 class="sig-card-title"><i class="bi bi-map me-2 text-ceeac"></i>SIG</h6></div>
                <div class="sig-card-body p-0">
                    @foreach([
                        ['Pays membres', $config['sig']['countries']],
                        ['SRC par défaut', $crsDefault?->name ?? $config['sig']['default_crs']],
                        ['Pagination par défaut', $config['sig']['pagination']],
                    ] as [$label, $value])
                    <div class="d-flex justify-content-between px-4 py-2 border-bottom gap-3" style="font-size:13px;">
                        <span class="text-muted">{{ $label }}</span>
                        <span class="fw-semibold">{{ $value }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Niveaux de sensibilité --}}
            <div class="sig-card">
                <div class="sig-card-header"><h6 class="sig-card-title"><i class="bi bi-shield-check me-2 text-ceeac"></i>Niveaux de sensibilité</h6></div>
                <div class="sig-card-body p-0">
                    @forelse($sensitivityLevels as $level)
                    <div class="d-flex align-items-center px-4 py-2 border-bottom gap-3" style="font-size:13px;">
                        <div style="width:10px;height:10px;border-radius:50%;background:{{ $level->color_hex ?? '#adb5bd' }};flex-shrink:0;"></div>
                        <div class="flex-grow-1 fw-semibold">{{ $level->name }}</div>
                        <span class="badge bg-light text-dark border" style="font-size:10px;">Niveau {{ $level->access_level }}</span>
                        @if($level->requires_approval)
                        <span class="badge bg-warning text-dark" style="font-size:10px;">Approbation requise</span>
                        @endif
                    </div>
                    @empty
                    <div class="text-center py-3 text-muted" style="font-size:13px;">Aucun niveau défini.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
