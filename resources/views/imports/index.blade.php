<x-app-layout>
    @php $title = 'Imports de donnees'; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Imports de donnees'],
    ]; @endphp
    @php $hasFilters = filled(request('status')) || filled(request('format')); @endphp

    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-upload me-2 text-ceeac"></i>Imports de donnees
            </h1>
            <p class="sig-page-subtitle">Integration de fichiers geospatiaux dans PostGIS</p>
        </div>
        @can('create', App\Models\ImportJob::class)
        <a href="{{ route('imports.create') }}" class="btn-ceeac">
            <i class="bi bi-plus-circle"></i> Nouvel import
        </a>
        @endcan
    </div>

    <div class="sig-card mb-4">
        <div class="sig-card-body">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-semibold" style="font-size:12px;">Statut</label>
                    <select name="status" class="form-select">
                        <option value="">Tous</option>
                        @foreach($statuses as $st)
                            <option value="{{ $st->value }}" @selected(request('status') === $st->value)>
                                {{ $st->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold" style="font-size:12px;">Format</label>
                    <select name="format" class="form-select">
                        <option value="">Tous</option>
                        @foreach($formats as $f)
                            <option value="{{ $f }}" @selected(request('format') === $f)>{{ strtoupper($f) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn-ceeac w-100"><i class="bi bi-funnel-fill"></i></button>
                </div>
            </form>
        </div>
    </div>

    <div class="sig-card">
        <div class="sig-card-header">
            <h6 class="sig-card-title">
                <i class="bi bi-list-task me-2 text-ceeac"></i>
                {{ $jobs->total() }} job{{ $jobs->total() > 1 ? 's' : '' }} d'import
            </h6>
        </div>

        @if($jobs->isEmpty())
        <div class="sig-card-body text-center py-5 text-muted">
            <i class="bi bi-upload fs-1 d-block mb-3 opacity-25"></i>
            <p class="mb-1 fw-semibold">{{ $hasFilters ? 'Aucun import ne correspond aux filtres.' : 'Aucun import trouve' }}</p>
            <p style="font-size:13px;">
                {{ $hasFilters ? 'Essayez de modifier ou reinitialiser les filtres.' : 'Lancez un import pour integrer des donnees geospatiales.' }}
            </p>
            @if($hasFilters)
            <a href="{{ route('imports.index') }}" class="btn btn-outline-secondary mt-2">
                <i class="bi bi-arrow-counterclockwise"></i> Reinitialiser les filtres
            </a>
            @endif
            @can('create', App\Models\ImportJob::class)
            <a href="{{ route('imports.create') }}" class="btn-ceeac mt-2">
                <i class="bi bi-plus-circle"></i> Lancer un import
            </a>
            @endcan
        </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size:13px;">
                <thead style="background:#f8fafc;font-size:11px;text-transform:uppercase;color:#6b7280;">
                    <tr>
                        <th class="ps-4">Nom / Fichier</th>
                        <th>Format</th>
                        <th>Couche cible</th>
                        <th>Statut</th>
                        <th>Progression</th>
                        <th>Lance par</th>
                        <th>Date</th>
                        <th class="pe-4 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jobs as $job)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold" style="color:var(--ceeac-blue-dark);">{{ $job->name }}</div>
                            <div class="text-muted" style="font-size:11px;">{{ $job->source_file_name ?? '-' }}</div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border" style="font-family:monospace;font-size:10px;">
                                {{ strtoupper($job->source_format) }}
                            </span>
                        </td>
                        <td>
                            @if($job->layer)
                                <a href="{{ route('layers.show', $job->layer) }}" class="text-decoration-none" style="font-size:12px;">
                                    {{ $job->layer->name }}
                                </a>
                            @elseif($job->target_table)
                                <code style="font-size:11px;">{{ $job->target_table }}</code>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $job->status->color() }}">
                                <i class="bi {{ $job->status->icon() }} me-1"></i>{{ $job->status->label() }}
                            </span>
                        </td>
                        <td>
                            @if($job->total_features > 0)
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height:6px;min-width:60px;">
                                    <div class="progress-bar bg-{{ $job->status->color() }}"
                                         style="width:{{ $job->progress_pct }}%"></div>
                                </div>
                                <span style="font-size:11px;white-space:nowrap;">
                                    {{ number_format($job->imported_features) }}/{{ number_format($job->total_features) }}
                                </span>
                            </div>
                            @else
                                <span class="text-muted" style="font-size:11px;">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="text-muted">{{ $job->user?->name ?? '-' }}</span>
                        </td>
                        <td>
                            <span class="text-muted" title="{{ $job->created_at->format('d/m/Y H:i') }}">
                                {{ $job->created_at->diffForHumans() }}
                            </span>
                        </td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('imports.show', $job) }}"
                               class="btn btn-sm btn-outline-secondary" title="Details">
                                <i class="bi bi-eye"></i>
                            </a>
                            @can('cancel', $job)
                            @if($job->canCancel())
                            <form method="POST" action="{{ route('imports.cancel', $job) }}" class="d-inline ms-1">
                                @csrf
                                <button class="btn btn-sm btn-outline-warning" title="Annuler"
                                        onclick="return confirm('Annuler cet import ?')">
                                    <i class="bi bi-stop-circle"></i>
                                </button>
                            </form>
                            @endif
                            @endcan
                            @can('delete', $job)
                            @if($job->status->isTerminal())
                            <form method="POST" action="{{ route('imports.destroy', $job) }}" class="d-inline ms-1">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Supprimer"
                                        onclick="return confirm('Supprimer ce job ?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                            @endcan
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($jobs->hasPages())
        <div class="sig-card-body border-top pt-3">
            {{ $jobs->links() }}
        </div>
        @endif
        @endif
    </div>

</x-app-layout>
