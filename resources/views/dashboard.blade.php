@php
    $title = 'Tableau de bord';
    $pendingStatuses = ['submitted', 'under_review'];

    $auditIcons = [
        'created'  => ['icon' => 'bi-plus-circle-fill', 'color' => 'text-success'],
        'updated'  => ['icon' => 'bi-pencil-fill',       'color' => 'text-primary'],
        'deleted'  => ['icon' => 'bi-trash-fill',        'color' => 'text-danger'],
        'restored' => ['icon' => 'bi-arrow-counterclockwise', 'color' => 'text-warning'],
    ];
@endphp

<x-app-layout>
    {{-- Page header --}}
    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-grid-1x2-fill me-2 text-ceeac"></i>Tableau de bord
            </h1>
            <p class="sig-page-subtitle">
                Vue d'ensemble du Système d'Information Géographique de la CEEAC
            </p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('cartes.show') }}" class="btn-ceeac">
                <i class="bi bi-map-fill"></i> Ouvrir la carte
            </a>
            @can('create-datasets')
            <a href="{{ route('datasets.create') }}" class="btn-ceeac-outline">
                <i class="bi bi-plus-circle"></i> Importer des données
            </a>
            @endcan
        </div>
    </div>

    {{-- ── KPI STATS ROW ── --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
            <a href="{{ route('layers.index') }}" class="text-decoration-none">
                <div class="sig-stat-card">
                    <div class="sig-stat-icon sig-stat-icon-blue">
                        <i class="bi bi-layers-fill"></i>
                    </div>
                    <div class="sig-stat-info">
                        <div class="sig-stat-value">{{ number_format($kpis['layers']) }}</div>
                        <div class="sig-stat-label">Couches SIG</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <a href="{{ route('datasets.index') }}" class="text-decoration-none">
                <div class="sig-stat-card">
                    <div class="sig-stat-icon sig-stat-icon-green">
                        <i class="bi bi-database-fill-check"></i>
                    </div>
                    <div class="sig-stat-info">
                        <div class="sig-stat-value">{{ number_format($kpis['datasets']) }}</div>
                        <div class="sig-stat-label">Jeux de données</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="sig-stat-card">
                <div class="sig-stat-icon sig-stat-icon-gold">
                    <i class="bi bi-flag-fill"></i>
                </div>
                <div class="sig-stat-info">
                    <div class="sig-stat-value">11</div>
                    <div class="sig-stat-label">Pays membres</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <a href="{{ route('documents.index') }}" class="text-decoration-none">
                <div class="sig-stat-card">
                    <div class="sig-stat-icon sig-stat-icon-purple">
                        <i class="bi bi-file-earmark-fill"></i>
                    </div>
                    <div class="sig-stat-info">
                        <div class="sig-stat-value">{{ number_format($kpis['docs']) }}</div>
                        <div class="sig-stat-label">Documents</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            @can('manage-users')
            <a href="{{ route('admin.users.index') }}" class="text-decoration-none">
            @endcan
                <div class="sig-stat-card">
                    <div class="sig-stat-icon sig-stat-icon-teal">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div class="sig-stat-info">
                        <div class="sig-stat-value">{{ number_format($kpis['users']) }}</div>
                        <div class="sig-stat-label">Utilisateurs</div>
                    </div>
                </div>
            @can('manage-users')
            </a>
            @endcan
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="sig-stat-card">
                <div class="sig-stat-icon {{ $kpis['pending'] > 0 ? 'sig-stat-icon-red' : 'sig-stat-icon-green' }}">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div class="sig-stat-info">
                    <div class="sig-stat-value">{{ number_format($kpis['pending']) }}</div>
                    <div class="sig-stat-label">En attente</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── FILE DE TRAVAIL ── --}}
    @if(!empty($workQueue))
    <div class="row g-4 mb-4">

        {{-- À valider (pour validateurs / admins) --}}
        @if(isset($workQueue['to_validate']) && $workQueue['to_validate']['total'] > 0)
        <div class="col-12">
            <div class="sig-card border-start border-warning border-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title">
                        <i class="bi bi-clock-history me-2 text-warning"></i>
                        À valider
                        <span class="badge bg-warning text-dark ms-2" style="font-size:11px;">
                            {{ $workQueue['to_validate']['total'] }}
                        </span>
                    </h6>
                </div>
                <div class="sig-card-body p-0">
                    <div class="row g-0">
                        {{-- Couches en attente --}}
                        @if($workQueue['to_validate']['layers']->isNotEmpty())
                        <div class="col-md-4 border-end">
                            <div class="px-3 py-2 border-bottom bg-light d-flex align-items-center gap-2" style="font-size:12px;font-weight:600;">
                                <i class="bi bi-layers-fill text-primary"></i> Couches SIG
                                <span class="badge bg-primary" style="font-size:9px;">{{ $workQueue['to_validate']['layers']->count() }}</span>
                            </div>
                            <ul class="list-group list-group-flush">
                                @foreach($workQueue['to_validate']['layers'] as $item)
                                @php $sc = config('sig.workflow.statuses.' . $item->status, []); @endphp
                                <li class="list-group-item px-3 py-2" style="font-size:12px;">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="flex-grow-1 overflow-hidden">
                                            <a href="{{ route('layers.show', $item) }}"
                                               class="text-decoration-none fw-semibold text-truncate d-block"
                                               style="color:var(--ceeac-blue-dark);font-size:12px;">
                                                {{ $item->name }}
                                            </a>
                                            <span class="text-muted" style="font-size:10.5px;">
                                                {{ $item->category?->name ?? '—' }} · {{ $item->updated_at->diffForHumans() }}
                                            </span>
                                        </div>
                                        <span class="badge bg-{{ $sc['color'] ?? 'secondary' }} flex-shrink-0" style="font-size:9px;">
                                            {{ $sc['label'] ?? $item->status }}
                                        </span>
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        {{-- Datasets en attente --}}
                        @if($workQueue['to_validate']['datasets']->isNotEmpty())
                        <div class="col-md-4 border-end">
                            <div class="px-3 py-2 border-bottom bg-light d-flex align-items-center gap-2" style="font-size:12px;font-weight:600;">
                                <i class="bi bi-database-fill text-success"></i> Datasets
                                <span class="badge bg-success" style="font-size:9px;">{{ $workQueue['to_validate']['datasets']->count() }}</span>
                            </div>
                            <ul class="list-group list-group-flush">
                                @foreach($workQueue['to_validate']['datasets'] as $item)
                                @php $sc = config('sig.workflow.statuses.' . $item->status, []); @endphp
                                <li class="list-group-item px-3 py-2" style="font-size:12px;">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="flex-grow-1 overflow-hidden">
                                            <a href="{{ route('datasets.show', $item) }}"
                                               class="text-decoration-none fw-semibold text-truncate d-block"
                                               style="color:var(--ceeac-blue-dark);font-size:12px;">
                                                {{ $item->title }}
                                            </a>
                                            <span class="text-muted" style="font-size:10.5px;">
                                                {{ $item->updated_at->diffForHumans() }}
                                            </span>
                                        </div>
                                        <span class="badge bg-{{ $sc['color'] ?? 'secondary' }} flex-shrink-0" style="font-size:9px;">
                                            {{ $sc['label'] ?? $item->status }}
                                        </span>
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        {{-- Documents en attente --}}
                        @if($workQueue['to_validate']['docs']->isNotEmpty())
                        <div class="col-md-4">
                            <div class="px-3 py-2 border-bottom bg-light d-flex align-items-center gap-2" style="font-size:12px;font-weight:600;">
                                <i class="bi bi-file-earmark-fill text-warning"></i> Documents
                                <span class="badge bg-warning text-dark" style="font-size:9px;">{{ $workQueue['to_validate']['docs']->count() }}</span>
                            </div>
                            <ul class="list-group list-group-flush">
                                @foreach($workQueue['to_validate']['docs'] as $item)
                                @php $sc = config('sig.workflow.statuses.' . $item->status, []); @endphp
                                <li class="list-group-item px-3 py-2" style="font-size:12px;">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="flex-grow-1 overflow-hidden">
                                            <a href="{{ route('documents.show', $item) }}"
                                               class="text-decoration-none fw-semibold text-truncate d-block"
                                               style="color:var(--ceeac-blue-dark);font-size:12px;">
                                                {{ $item->title }}
                                            </a>
                                            <span class="text-muted" style="font-size:10.5px;">
                                                {{ $item->updated_at->diffForHumans() }}
                                            </span>
                                        </div>
                                        <span class="badge bg-{{ $sc['color'] ?? 'secondary' }} flex-shrink-0" style="font-size:9px;">
                                            {{ $sc['label'] ?? $item->status }}
                                        </span>
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- Mes soumissions + Imports + Notifications --}}
        @php
            $hasSubmissions   = isset($workQueue['my_submissions'])  && $workQueue['my_submissions']->isNotEmpty();
            $hasImports       = isset($workQueue['imports'])          && $workQueue['imports']->isNotEmpty();
            $hasNotifications = isset($workQueue['notifications'])    && $workQueue['notifications']->isNotEmpty();
            $colWidth = ($hasSubmissions && ($hasImports || $hasNotifications)) ? 'col-lg-6' : 'col-12';
        @endphp

        {{-- Mes soumissions en cours --}}
        @if($hasSubmissions)
        <div class="{{ $colWidth }}">
            <div class="sig-card h-100">
                <div class="sig-card-header">
                    <h6 class="sig-card-title">
                        <i class="bi bi-send me-2 text-ceeac"></i>Mes soumissions en cours
                    </h6>
                </div>
                <div class="sig-card-body p-0">
                    <ul class="list-group list-group-flush">
                        @foreach($workQueue['my_submissions'] as $item)
                        @php
                            $sc  = config('sig.workflow.statuses.' . $item['status'], []);
                            $ico = $item['type'] === 'layer' ? 'bi-layers-fill text-primary' : 'bi-database-fill text-success';
                        @endphp
                        <li class="list-group-item px-3 py-2">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi {{ $ico }} flex-shrink-0" style="font-size:13px;"></i>
                                <div class="flex-grow-1 overflow-hidden">
                                    <a href="{{ $item['url'] }}"
                                       class="text-decoration-none fw-semibold text-truncate d-block"
                                       style="color:var(--ceeac-blue-dark);font-size:12px;">
                                        {{ $item['title'] }}
                                    </a>
                                    <span class="text-muted" style="font-size:10.5px;">
                                        {{ $item['date']->diffForHumans() }}
                                    </span>
                                </div>
                                <span class="badge bg-{{ $sc['color'] ?? 'secondary' }} flex-shrink-0" style="font-size:9px;">
                                    {{ $sc['label'] ?? $item['status'] }}
                                </span>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif

        {{-- Imports récents + Notifications (côte à côte ou pleine largeur) --}}
        @if($hasImports || $hasNotifications)
        <div class="{{ $hasSubmissions ? $colWidth : 'col-12' }}">
            <div class="row g-4 h-100">

                @if($hasImports)
                <div class="{{ $hasNotifications ? 'col-md-6' : 'col-12' }}">
                    <div class="sig-card h-100">
                        <div class="sig-card-header">
                            <h6 class="sig-card-title">
                                <i class="bi bi-cloud-upload me-2 text-ceeac"></i>Imports récents
                            </h6>
                            <a href="{{ route('imports.index') }}" style="font-size:12px;">Tout voir</a>
                        </div>
                        <div class="sig-card-body p-0">
                            <ul class="list-group list-group-flush">
                                @foreach($workQueue['imports'] as $imp)
                                <li class="list-group-item px-3 py-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi {{ $imp->status->icon() }} text-{{ $imp->status->color() }} flex-shrink-0" style="font-size:14px;"></i>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <a href="{{ route('imports.show', $imp) }}"
                                               class="text-decoration-none fw-semibold text-truncate d-block"
                                               style="color:var(--ceeac-blue-dark);font-size:12px;">
                                                {{ $imp->name ?? $imp->source_file_name ?? 'Import #' . $imp->id }}
                                            </a>
                                            <span class="text-muted" style="font-size:10.5px;">
                                                {{ $imp->created_at->diffForHumans() }}
                                            </span>
                                        </div>
                                        <span class="badge bg-{{ $imp->status->color() }} flex-shrink-0" style="font-size:9px;">
                                            {{ $imp->status->label() }}
                                        </span>
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                @endif

                @if($hasNotifications)
                <div class="{{ $hasImports ? 'col-md-6' : 'col-12' }}">
                    <div class="sig-card h-100">
                        <div class="sig-card-header">
                            <h6 class="sig-card-title">
                                <i class="bi bi-bell-fill me-2 text-ceeac"></i>Notifications
                                <span class="badge bg-danger ms-1" style="font-size:10px;">
                                    {{ $workQueue['notifications']->count() }}
                                </span>
                            </h6>
                            <a href="{{ route('notifications.index') }}" style="font-size:12px;">Tout voir</a>
                        </div>
                        <div class="sig-card-body p-0">
                            <ul class="list-group list-group-flush">
                                @foreach($workQueue['notifications'] as $notif)
                                @php
                                    $nd = $notif->data;
                                    $nColor = $nd['color'] ?? 'secondary';
                                    $nIcon  = $nd['icon']  ?? 'bi-bell';
                                @endphp
                                <li class="list-group-item px-3 py-2">
                                    <div class="d-flex align-items-start gap-2">
                                        <span class="badge bg-{{ $nColor }} flex-shrink-0 mt-1"
                                              style="width:24px;height:24px;display:flex;align-items:center;justify-content:center;border-radius:50%;font-size:11px;">
                                            <i class="bi {{ $nIcon }}"></i>
                                        </span>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <div class="text-truncate" style="font-size:12px;font-weight:500;color:var(--ceeac-blue-dark);">
                                                {{ $nd['message'] ?? '' }}
                                            </div>
                                            <span class="text-muted" style="font-size:10.5px;">
                                                {{ $notif->created_at->diffForHumans() }}
                                            </span>
                                        </div>
                                        @if(!empty($nd['url']))
                                        <a href="{{ $nd['url'] }}" class="text-muted flex-shrink-0" style="font-size:11px;">
                                            <i class="bi bi-arrow-right"></i>
                                        </a>
                                        @endif
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                @endif

            </div>
        </div>
        @endif

    </div>
    @endif

    {{-- ── MAP + RECENT ACTIVITY ── --}}
    <div class="row g-4 mb-4">

        {{-- Mini-carte OpenLayers --}}
        <div class="col-lg-8">
            <div class="sig-card">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-map me-2 text-ceeac"></i>Carte de la zone CEEAC</h6>
                    <a href="{{ route('cartes.show') }}" class="btn-ceeac" style="font-size:12px;padding:5px 14px;">
                        <i class="bi bi-arrows-fullscreen"></i> Plein écran
                    </a>
                </div>
                <div id="dashboard-map" style="height:360px;border-radius:0 0 10px 10px;"></div>
            </div>
        </div>

        {{-- Activité récente --}}
        <div class="col-lg-4">
            <div class="sig-card h-100">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-clock me-2 text-ceeac"></i>Activité récente</h6>
                    @can('view-audit')
                    <a href="{{ route('admin.audit.index') }}" style="font-size:12px;">Tout voir</a>
                    @endcan
                </div>
                <div class="sig-card-body p-0">
                    @if($recentActivity->isEmpty())
                    <div class="text-center text-muted py-4" style="font-size:13px;">
                        <i class="bi bi-inbox fs-4 d-block mb-2 opacity-25"></i>
                        Aucune activité récente
                    </div>
                    @else
                    <ul class="list-group list-group-flush">
                        @foreach($recentActivity as $audit)
                        @php
                            $ai = $auditIcons[$audit->event] ?? ['icon' => 'bi-activity', 'color' => 'text-secondary'];
                        @endphp
                        <li class="list-group-item px-3 py-2" style="font-size:12px;">
                            <div class="d-flex align-items-start gap-2">
                                <i class="bi {{ $ai['icon'] }} {{ $ai['color'] }} mt-1" style="font-size:13px;flex-shrink:0;"></i>
                                <div class="flex-grow-1 overflow-hidden">
                                    <div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;font-weight:500;color:var(--ceeac-blue-dark);">
                                        {{ $audit->event }} — {{ class_basename($audit->auditable_type) }}
                                        <span class="text-muted">#{{ $audit->auditable_id }}</span>
                                    </div>
                                    <div class="text-muted" style="font-size:10.5px;">
                                        {{ $audit->user?->name ?? 'Système' }} ·
                                        {{ $audit->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ── COUCHES RÉCENTES + PROJETS ACTIFS ── --}}
    <div class="row g-4 mb-4">

        {{-- Dernières couches publiées --}}
        <div class="col-lg-6">
            <div class="sig-card h-100">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-layers me-2 text-ceeac"></i>Couches récentes</h6>
                    <a href="{{ route('layers.index') }}" style="font-size:12px;">Tout voir</a>
                </div>
                @if($recentLayers->isEmpty())
                <div class="sig-card-body text-center text-muted py-4" style="font-size:13px;">
                    <i class="bi bi-layers fs-3 d-block mb-2 opacity-25"></i>
                    Aucune couche publiée
                </div>
                @else
                <div class="sig-card-body p-0">
                    <ul class="list-group list-group-flush">
                        @foreach($recentLayers as $layer)
                        <li class="list-group-item px-4 py-2 d-flex align-items-center gap-3" style="font-size:13px;">
                            <div class="sig-stat-icon sig-stat-icon-blue flex-shrink-0" style="width:32px;height:32px;font-size:13px;">
                                <i class="bi bi-layers"></i>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="{{ route('layers.show', $layer) }}"
                                   class="fw-semibold text-decoration-none"
                                   style="color:var(--ceeac-blue-dark);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;display:block;">
                                    {{ $layer->name }}
                                </a>
                                <div class="text-muted" style="font-size:10.5px;">
                                    {{ $layer->category?->name ?? '—' }} ·
                                    {{ $layer->updated_at->diffForHumans() }}
                                </div>
                            </div>
                            <span class="badge bg-info text-white flex-shrink-0" style="font-size:10px;">Publié</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>
        </div>

        {{-- Projets actifs --}}
        <div class="col-lg-6">
            <div class="sig-card h-100">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-kanban me-2 text-ceeac"></i>Projets actifs</h6>
                    <a href="{{ route('projects.index') }}" style="font-size:12px;">Tout voir</a>
                </div>
                @if($activeProjects->isEmpty())
                <div class="sig-card-body text-center text-muted py-4" style="font-size:13px;">
                    <i class="bi bi-kanban fs-3 d-block mb-2 opacity-25"></i>
                    Aucun projet actif
                </div>
                @else
                <div class="sig-card-body p-0">
                    <ul class="list-group list-group-flush">
                        @foreach($activeProjects as $project)
                        <li class="list-group-item px-4 py-2" style="font-size:13px;">
                            <div class="d-flex align-items-center gap-3 mb-1">
                                <div class="flex-grow-1 overflow-hidden">
                                    <a href="{{ route('projects.show', $project) }}"
                                       class="fw-semibold text-decoration-none"
                                       style="color:var(--ceeac-blue-dark);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;display:block;">
                                        {{ $project->title }}
                                    </a>
                                    <div class="text-muted" style="font-size:10.5px;">
                                        {{ $project->updated_at->diffForHumans() }}
                                        @if($project->end_date)
                                        · Fin : {{ $project->end_date->format('d/m/Y') }}
                                        @endif
                                    </div>
                                </div>
                                <span class="text-muted flex-shrink-0" style="font-size:11px;font-weight:600;">
                                    {{ $project->progress_percent ?? 0 }}%
                                </span>
                            </div>
                            <div class="progress" style="height:4px;border-radius:2px;">
                                <div class="progress-bar bg-success" style="width:{{ $project->progress_percent ?? 0 }}%;"></div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ── MODULES RAPIDES ── --}}
    <div class="row g-3 mb-4">
        <div class="col-12">
            <h6 class="sig-card-title mb-3">
                <i class="bi bi-grid me-2 text-ceeac"></i>Accès rapide aux modules
            </h6>
        </div>

        @php
        $modules = [
            ['icon' => 'bi-map-fill',                    'color' => 'sig-stat-icon-blue',   'label' => 'Cartes & Visualisation', 'route' => 'cartes.show',     'desc' => 'Visualiser et explorer les couches SIG'],
            ['icon' => 'bi-layers-fill',                 'color' => 'sig-stat-icon-blue',   'label' => 'Couches SIG',            'route' => 'layers.index',    'desc' => 'Gérer les couches cartographiques'],
            ['icon' => 'bi-database-fill',               'color' => 'sig-stat-icon-green',  'label' => 'Jeux de données',        'route' => 'datasets.index',  'desc' => 'Catalogue et import de données'],
            ['icon' => 'bi-building',                    'color' => 'sig-stat-icon-purple', 'label' => 'Organisations',          'route' => 'organisations.index', 'desc' => 'Organisations et institutions'],
            ['icon' => 'bi-kanban-fill',                 'color' => 'sig-stat-icon-teal',   'label' => 'Projets',                'route' => 'projects.index',  'desc' => 'Gestion des projets géospatiaux'],
            ['icon' => 'bi-file-earmark-fill',           'color' => 'sig-stat-icon-purple', 'label' => 'Documents',              'route' => 'documents.index', 'desc' => 'Bibliothèque documentaire'],
        ];
        @endphp

        @foreach($modules as $mod)
        <div class="col-6 col-md-4 col-lg-2">
            <a href="{{ route($mod['route']) }}" class="text-decoration-none">
                <div class="sig-card h-100 p-3 d-flex align-items-start gap-3" style="transition:box-shadow .2s;">
                    <div class="sig-stat-icon {{ $mod['color'] }} flex-shrink-0" style="width:40px;height:40px;font-size:17px;">
                        <i class="bi {{ $mod['icon'] }}"></i>
                    </div>
                    <div class="overflow-hidden">
                        <div style="font-size:13px;font-weight:700;color:var(--ceeac-blue-dark);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $mod['label'] }}</div>
                        <div style="font-size:11px;color:#9ca3af;margin-top:2px;line-height:1.3;">{{ $mod['desc'] }}</div>
                    </div>
                </div>
            </a>
        </div>
        @endforeach

        @can('manage-users')
        <div class="col-6 col-md-4 col-lg-2">
            <a href="{{ route('admin.users.index') }}" class="text-decoration-none">
                <div class="sig-card h-100 p-3 d-flex align-items-start gap-3">
                    <div class="sig-stat-icon sig-stat-icon-red flex-shrink-0" style="width:40px;height:40px;font-size:17px;">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>
                    <div class="overflow-hidden">
                        <div style="font-size:13px;font-weight:700;color:var(--ceeac-blue-dark);">Administration</div>
                        <div style="font-size:11px;color:#9ca3af;margin-top:2px;line-height:1.3;">Utilisateurs, rôles, audit</div>
                    </div>
                </div>
            </a>
        </div>
        @endcan
    </div>

    {{-- ── PAYS MEMBRES ── --}}
    <div class="sig-card">
        <div class="sig-card-header">
            <h6 class="sig-card-title">
                <i class="bi bi-flag-fill me-2 text-ceeac"></i>États membres de la CEEAC
                <span class="ms-2 badge bg-light text-dark border" style="font-size:11px;">{{ $memberCountries->count() }}</span>
            </h6>
            @can('view-countries')
            <a href="{{ route('referentiels.pays.index') }}" style="font-size:12px;">
                Voir tous <i class="bi bi-arrow-right ms-1"></i>
            </a>
            @endcan
        </div>
        <div class="sig-card-body">
            @if($memberCountries->isEmpty())
            <div class="text-center text-muted py-4" style="font-size:13px;">
                <i class="bi bi-flag fs-3 d-block mb-2 opacity-25"></i>
                Aucun pays membre en base de données.
                <div style="font-size:11px;margin-top:4px;">Lancez <code>php artisan db:seed</code> pour initialiser les données.</div>
            </div>
            @else
            <div class="row g-2">
                @foreach($memberCountries as $country)
                <div class="col-6 col-md-4 col-lg-3 col-xl-2">
                    @can('view-countries')
                    <a href="{{ route('referentiels.pays.show', $country) }}" class="text-decoration-none">
                    @endcan
                        <div class="d-flex align-items-center gap-2 p-2 rounded border country-card"
                             style="background:#f8fafc;transition:all .15s;cursor:{{ auth()->user()->can('view-countries') ? 'pointer' : 'default' }};">
                            <img src="https://flagcdn.com/24x18/{{ strtolower($country->iso2) }}.png"
                                 alt="{{ $country->name }}" width="24" height="18"
                                 onerror="this.style.display='none'"
                                 style="border-radius:2px;flex-shrink:0;">
                            <div class="overflow-hidden">
                                <div style="font-size:12.5px;font-weight:600;color:var(--ceeac-blue-dark);
                                            white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                    {{ $country->name }}
                                </div>
                                @if($country->capital)
                                <div style="font-size:10.5px;color:#9ca3af;">{{ $country->capital }}</div>
                                @endif
                            </div>
                            @can('view-countries')
                            <i class="bi bi-chevron-right ms-auto text-muted flex-shrink-0"
                               style="font-size:10px;opacity:.5;"></i>
                            @endcan
                        </div>
                    @can('view-countries')
                    </a>
                    @endcan
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    @push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ol@v9.2.4/ol.css">
    <style>
        #dashboard-map { background: #e8ecef; }
        .ol-zoom { display: none; }
        .ol-attribution { font-size: 10px; }
        a:hover .country-card {
            background: #eff6ff !important;
            border-color: var(--ceeac-blue) !important;
            box-shadow: 0 2px 8px rgba(0,74,152,.12);
        }
        a:hover .country-card .bi-chevron-right {
            opacity: 1 !important;
            color: var(--ceeac-blue) !important;
        }
    </style>
    @endpush

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/ol@v9.2.4/dist/ol.js"></script>
    <script>
    (function () {
        const bbox = {
            minLon: {{ config('sig.spatial.ceeac_bbox.min_lon') }},
            minLat: {{ config('sig.spatial.ceeac_bbox.min_lat') }},
            maxLon: {{ config('sig.spatial.ceeac_bbox.max_lon') }},
            maxLat: {{ config('sig.spatial.ceeac_bbox.max_lat') }},
        };

        const map = new ol.Map({
            target: 'dashboard-map',
            layers: [
                new ol.layer.Tile({ source: new ol.source.OSM() }),
            ],
            view: new ol.View({
                center: ol.proj.fromLonLat([18, 0]),
                zoom: 4,
            }),
            controls: ol.control.defaults.defaults({ zoom: false, rotate: false }),
            interactions: ol.interaction.defaults.defaults({ mouseWheelZoom: false, doubleClickZoom: false }),
        });

        // Cadrer sur la CEEAC au démarrage
        const extent = ol.proj.transformExtent(
            [bbox.minLon, bbox.minLat, bbox.maxLon, bbox.maxLat],
            'EPSG:4326', 'EPSG:3857'
        );
        map.getView().fit(extent, { padding: [20, 20, 20, 20] });

        // Permettre de cliquer pour ouvrir la carte plein écran
        document.getElementById('dashboard-map').style.cursor = 'pointer';
        map.on('click', function () {
            window.location.href = '{{ route('cartes.show') }}';
        });
    })();
    </script>
    @endpush
</x-app-layout>
