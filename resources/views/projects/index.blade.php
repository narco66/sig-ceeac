<x-app-layout>
    @php $title = 'Projets'; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Projets'],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-kanban-fill me-2 text-ceeac"></i>Projets
            </h1>
            <p class="sig-page-subtitle">Projets géospatiaux de la CEEAC</p>
        </div>
        @can('create', App\Models\Project::class)
        <a href="{{ route('projects.create') }}" class="btn-ceeac">
            <i class="bi bi-plus-circle"></i> Nouveau projet
        </a>
        @endcan
    </div>

    {{-- Filtres --}}
    <div class="sig-card mb-4">
        <div class="sig-card-body">
            <form method="GET" action="{{ route('projects.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-5">
                    <label class="form-label fw-semibold" style="font-size:12px;">Recherche</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control"
                               placeholder="Titre, code…" value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label fw-semibold" style="font-size:12px;">Statut</label>
                    <select name="status" class="form-select">
                        <option value="">Tous</option>
                        @foreach($statuses as $val => $info)
                            <option value="{{ $val }}" @selected(request('status') === $val)>{{ $info['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label fw-semibold" style="font-size:12px;">Priorité</label>
                    <select name="priority" class="form-select">
                        <option value="">Toutes</option>
                        @foreach($priorities as $val => $info)
                            <option value="{{ $val }}" @selected(request('priority') === $val)>{{ $info['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <button type="submit" class="btn-ceeac w-100">
                        <i class="bi bi-funnel-fill"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Grille de projets --}}
    @if($projects->isEmpty())
    <div class="sig-card">
        <div class="sig-card-body text-center py-5 text-muted">
            <i class="bi bi-kanban fs-1 d-block mb-3 opacity-25"></i>
            <p class="mb-1 fw-semibold">Aucun projet trouvé</p>
            @can('create', App\Models\Project::class)
            <a href="{{ route('projects.create') }}" class="btn-ceeac mt-2">
                <i class="bi bi-plus-circle"></i> Créer un projet
            </a>
            @endcan
        </div>
    </div>
    @else
    <div class="row g-3 mb-3">
        @foreach($projects as $project)
        @php
            $st = $statuses[$project->status] ?? ['label' => $project->status, 'color' => 'secondary'];
            $pr = $priorities[$project->priority] ?? ['label' => $project->priority, 'color' => 'secondary'];
        @endphp
        <div class="col-12 col-md-6 col-xl-4">
            <div class="sig-card h-100" style="border-top: 3px solid var(--bs-{{ $st['color'] }}, #6c757d);">
                <div class="sig-card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-{{ $st['color'] }}">{{ $st['label'] }}</span>
                        <span class="badge bg-{{ $pr['color'] }}">{{ $pr['label'] }}</span>
                    </div>
                    <div class="fw-bold mb-1" style="font-size:14px;color:var(--ceeac-blue-dark);">
                        <a href="{{ route('projects.show', $project) }}" class="text-decoration-none" style="color:inherit;">
                            {{ $project->title }}
                        </a>
                    </div>
                    <div class="text-muted mb-2" style="font-size:11px;font-family:monospace;">{{ $project->code }}</div>

                    @if($project->description)
                    <p class="text-muted mb-3" style="font-size:12px;line-height:1.5;">
                        {{ Str::limit($project->description, 100) }}
                    </p>
                    @endif

                    {{-- Progression --}}
                    @if($project->progress_percent > 0)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1" style="font-size:11px;">
                            <span class="text-muted">Progression</span>
                            <span class="fw-bold">{{ $project->progress_percent }}%</span>
                        </div>
                        <div class="progress" style="height:6px;">
                            <div class="progress-bar bg-{{ $st['color'] }}"
                                 style="width:{{ $project->progress_percent }}%"></div>
                        </div>
                    </div>
                    @endif

                    <div class="d-flex justify-content-between align-items-center" style="font-size:12px;">
                        <span class="text-muted">
                            @if($project->start_date && $project->end_date)
                                <i class="bi bi-calendar-range me-1"></i>
                                {{ $project->start_date->format('m/Y') }} → {{ $project->end_date->format('m/Y') }}
                            @elseif($project->leadUser)
                                <i class="bi bi-person me-1"></i>{{ $project->leadUser->name }}
                            @endif
                        </span>
                        <div class="d-flex gap-1">
                            <a href="{{ route('projects.show', $project) }}"
                               class="btn btn-sm btn-outline-secondary" title="Voir">
                                <i class="bi bi-eye"></i>
                            </a>
                            @can('update', $project)
                            <a href="{{ route('projects.edit', $project) }}"
                               class="btn btn-sm btn-outline-primary" title="Modifier">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @if($projects->hasPages())
    <div class="sig-card">
        <div class="sig-card-body">{{ $projects->links() }}</div>
    </div>
    @endif
    @endif
</x-app-layout>
