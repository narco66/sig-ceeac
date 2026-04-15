<x-app-layout>
    @php
    $title = $project->title;
    $statuses = [
        'draft'     => ['label' => 'Brouillon',  'color' => 'secondary'],
        'active'    => ['label' => 'Actif',       'color' => 'success'],
        'on_hold'   => ['label' => 'En pause',    'color' => 'warning'],
        'completed' => ['label' => 'Terminé',     'color' => 'info'],
        'cancelled' => ['label' => 'Annulé',      'color' => 'danger'],
        'archived'  => ['label' => 'Archivé',     'color' => 'dark'],
    ];
    $priorities = [
        'low'      => ['label' => 'Basse',    'color' => 'secondary'],
        'medium'   => ['label' => 'Moyenne',  'color' => 'primary'],
        'high'     => ['label' => 'Haute',    'color' => 'warning'],
        'critical' => ['label' => 'Critique', 'color' => 'danger'],
    ];
    $st = $statuses[$project->status] ?? ['label' => $project->status, 'color' => 'secondary'];
    $pr = $priorities[$project->priority] ?? ['label' => $project->priority, 'color' => 'secondary'];
    @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Projets', 'url' => route('projects.index')],
        ['label' => Str::limit($project->title, 40)],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-{{ $st['color'] }} fs-6">{{ $st['label'] }}</span>
                <span class="badge bg-{{ $pr['color'] }}">Priorité {{ $pr['label'] }}</span>
                @if($project->is_public)
                <span class="badge bg-info"><i class="bi bi-globe me-1"></i>Public</span>
                @endif
            </div>
            <h1 class="sig-page-title">
                <i class="bi bi-kanban-fill me-2 text-ceeac"></i>{{ $project->title }}
            </h1>
            <p class="sig-page-subtitle" style="font-family:monospace;">{{ $project->code }}</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            @can('update', $project)
            <a href="{{ route('projects.edit', $project) }}" class="btn-ceeac-outline">
                <i class="bi bi-pencil"></i> Modifier
            </a>
            @endcan
            @can('delete', $project)
            <form method="POST" action="{{ route('projects.destroy', $project) }}"
                  onsubmit="return confirm('Supprimer ce projet ?')">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
            </form>
            @endcan
        </div>
    </div>

    {{-- Progression --}}
    @if($project->progress_percent > 0)
    <div class="sig-card mb-4">
        <div class="sig-card-body">
            <div class="d-flex justify-content-between mb-2" style="font-size:13px;">
                <span class="fw-semibold">Progression du projet</span>
                <span class="fw-bold text-ceeac">{{ $project->progress_percent }}%</span>
            </div>
            <div class="progress" style="height:10px;border-radius:5px;">
                <div class="progress-bar bg-{{ $st['color'] }}"
                     style="width:{{ $project->progress_percent }}%;border-radius:5px;"></div>
            </div>
        </div>
    </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">

            @if($project->description)
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-file-text me-2 text-ceeac"></i>Description</h6>
                </div>
                <div class="sig-card-body">
                    <p class="mb-0" style="font-size:14px;line-height:1.7;">{{ $project->description }}</p>
                </div>
            </div>
            @endif

            @if($project->objectives)
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-bullseye me-2 text-ceeac"></i>Objectifs</h6>
                </div>
                <div class="sig-card-body">
                    <p class="mb-0" style="font-size:14px;line-height:1.7;">{{ $project->objectives }}</p>
                </div>
            </div>
            @endif

            {{-- Membres --}}
            @if($project->members->isNotEmpty())
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title">
                        <i class="bi bi-people-fill me-2 text-ceeac"></i>
                        Équipe ({{ $project->members->count() }})
                    </h6>
                </div>
                <div class="sig-card-body p-0">
                    <ul class="list-group list-group-flush" style="font-size:13px;">
                        @foreach($project->members as $member)
                        <li class="list-group-item px-4 py-2 d-flex align-items-center gap-3">
                            <div class="sig-user-avatar" style="width:32px;height:32px;font-size:12px;flex-shrink:0;">
                                {{ strtoupper(substr($member->name, 0, 2)) }}
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $member->name }}</div>
                                <div class="text-muted" style="font-size:11px;">{{ $member->pivot->role }}</div>
                            </div>
                            @if($member->id === $project->lead_user_id)
                            <span class="ms-auto badge bg-warning text-dark">Chef de projet</span>
                            @endif
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            {{-- Couches SIG --}}
            @if($project->layers->isNotEmpty())
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title">
                        <i class="bi bi-layers me-2 text-ceeac"></i>
                        Couches SIG ({{ $project->layers->count() }})
                    </h6>
                </div>
                <div class="sig-card-body p-0">
                    <ul class="list-group list-group-flush" style="font-size:13px;">
                        @foreach($project->layers as $layer)
                        <li class="list-group-item px-4 py-2 d-flex justify-content-between align-items-center">
                            <a href="{{ route('layers.show', $layer) }}" class="fw-semibold text-decoration-none" style="color:var(--ceeac-blue-dark);">
                                {{ $layer->name }}
                            </a>
                            <span class="badge bg-{{ $layer->statusColor() }}">{{ $layer->statusLabel() }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            {{-- Documents récents --}}
            @if($project->documents->isNotEmpty())
            <div class="sig-card">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-file-earmark me-2 text-ceeac"></i>Documents récents</h6>
                    <a href="{{ route('documents.index') }}?project_id={{ $project->id }}" style="font-size:12px;">Tous voir</a>
                </div>
                <div class="sig-card-body p-0">
                    <ul class="list-group list-group-flush" style="font-size:13px;">
                        @foreach($project->documents as $doc)
                        <li class="list-group-item px-4 py-2 d-flex justify-content-between align-items-center">
                            <a href="{{ route('documents.show', $doc) }}" class="text-decoration-none" style="color:var(--ceeac-blue-dark);">
                                {{ Str::limit($doc->title, 50) }}
                            </a>
                            <span class="text-muted ms-2" style="font-size:11px;white-space:nowrap;">{{ $doc->created_at->diffForHumans() }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

        </div>

        <div class="col-lg-4">

            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-card-list me-2 text-ceeac"></i>Détails</h6>
                </div>
                <div class="sig-card-body">
                    <div class="d-flex flex-column gap-2" style="font-size:13px;">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Chef de projet</span>
                            <span class="fw-semibold">{{ $project->leadUser?->name ?? '—' }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Organisation</span>
                            <span>{{ $project->organisation?->acronym ?? $project->organisation?->name ?? '—' }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Domaine</span>
                            <span>{{ $project->domain?->name ?? '—' }}</span>
                        </div>
                        <hr class="my-1">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Début</span>
                            <span>{{ $project->start_date?->format('d/m/Y') ?? '—' }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Fin prévue</span>
                            <span>
                                {{ $project->end_date?->format('d/m/Y') ?? '—' }}
                                @if($project->end_date && $project->end_date->isPast() && !in_array($project->status, ['completed','cancelled','archived']))
                                <span class="badge bg-danger ms-1" style="font-size:9px;">Dépassé</span>
                                @endif
                            </span>
                        </div>
                        @if($project->budget)
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Budget</span>
                            <span>{{ number_format($project->budget, 0, ',', ' ') }} {{ $project->currency_code }}</span>
                        </div>
                        @endif
                        <hr class="my-1">
                        @if($project->countries->isNotEmpty())
                        <div>
                            <div class="text-muted mb-1">Pays concernés</div>
                            <div class="d-flex flex-wrap gap-1">
                                @foreach($project->countries as $c)
                                <span class="badge bg-light text-dark border">{{ $c->iso2 }}</span>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="sig-card">
                <div class="sig-card-body d-flex flex-column gap-2">
                    <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-left me-1"></i> Retour à la liste
                    </a>
                    @can('update', $project)
                    <a href="{{ route('projects.edit', $project) }}" class="btn-ceeac w-100 text-center" style="font-size:13px;">
                        <i class="bi bi-pencil me-1"></i> Modifier
                    </a>
                    @endcan
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
