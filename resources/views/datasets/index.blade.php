<x-app-layout>
    @php $title = 'Jeux de données'; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Jeux de données'],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-database-fill me-2 text-ceeac"></i>Jeux de données
            </h1>
            <p class="sig-page-subtitle">Catalogue des données géospatiales de la CEEAC</p>
        </div>
        <div class="d-flex gap-2">
            @can('viewAny', App\Models\Dataset::class)
            <a href="{{ route('datasets.export', request()->query()) }}" class="btn-ceeac-outline">
                <i class="bi bi-file-earmark-excel"></i> Exporter
            </a>
            @endcan
            @can('create', App\Models\Dataset::class)
            <a href="{{ route('datasets.create') }}" class="btn-ceeac">
                <i class="bi bi-plus-circle"></i> Importer un jeu de données
            </a>
            @endcan
        </div>
    </div>

    {{-- Filtres --}}
    <div class="sig-card mb-4">
        <div class="sig-card-body">
            <form method="GET" action="{{ route('datasets.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold" style="font-size:12px;">Recherche</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control"
                               placeholder="Titre, code, description…" value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-6 col-md-2">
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
                <div class="col-6 col-md-2">
                    <label class="form-label fw-semibold" style="font-size:12px;">Format</label>
                    <select name="format" class="form-select">
                        <option value="">Tous</option>
                        @foreach($formats as $val => $label)
                            <option value="{{ $val }}" @selected(request('format') === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label fw-semibold" style="font-size:12px;">Accès</label>
                    <select name="access_type" class="form-select">
                        <option value="">Tous</option>
                        @foreach($accessTypes as $val => $info)
                            <option value="{{ $val }}" @selected(request('access_type') === $val)>{{ $info['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label fw-semibold" style="font-size:12px;">Catégorie</label>
                    <select name="category_id" class="form-select">
                        <option value="">Toutes</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <button type="submit" class="btn-ceeac w-100">
                        <i class="bi bi-funnel-fill"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Tableau --}}
    <div class="sig-card">
        <div class="sig-card-header">
            <h6 class="sig-card-title">
                <i class="bi bi-table me-2 text-ceeac"></i>
                {{ $datasets->total() }} jeu{{ $datasets->total() > 1 ? 'x' : '' }} de données
            </h6>
            <span class="text-muted" style="font-size:12px;">Page {{ $datasets->currentPage() }} / {{ $datasets->lastPage() }}</span>
        </div>

        @if($datasets->isEmpty())
        <div class="sig-card-body text-center py-5 text-muted">
            <i class="bi bi-database fs-1 d-block mb-3 opacity-25"></i>
            <p class="mb-1 fw-semibold">Aucun jeu de données trouvé</p>
            @can('create', App\Models\Dataset::class)
            <a href="{{ route('datasets.create') }}" class="btn-ceeac mt-2">
                <i class="bi bi-plus-circle"></i> Importer
            </a>
            @endcan
        </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size:13px;">
                <thead style="background:#f8fafc;font-size:11.5px;text-transform:uppercase;letter-spacing:.5px;color:#6b7280;">
                    <tr>
                        <th class="ps-4">Code / Titre</th>
                        <th>Format</th>
                        <th>Accès</th>
                        <th>Statut</th>
                        <th>Propriétaire</th>
                        <th>Mise à jour</th>
                        <th class="pe-4 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($datasets as $ds)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold" style="color:var(--ceeac-blue-dark);">{{ $ds->title }}</div>
                            <div class="text-muted" style="font-size:11px;font-family:monospace;">{{ $ds->code }}</div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border" style="font-family:monospace;font-size:10px;">
                                {{ strtoupper($ds->format) }}
                            </span>
                        </td>
                        <td>
                            @php $at = $accessTypes[$ds->access_type] ?? ['label' => $ds->access_type, 'color' => 'secondary', 'icon' => 'bi-lock']; @endphp
                            <span class="badge bg-{{ $at['color'] }}">
                                <i class="bi {{ $at['icon'] }} me-1"></i>{{ $at['label'] }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $ds->statusColor() }}">
                                <i class="bi {{ $ds->statusIcon() }} me-1"></i>{{ $ds->statusLabel() }}
                            </span>
                        </td>
                        <td class="text-muted">{{ $ds->owner?->name ?? '—' }}</td>
                        <td class="text-muted">{{ $ds->updated_at->diffForHumans() }}</td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('datasets.show', $ds) }}"
                               class="btn btn-sm btn-outline-secondary" title="Voir">
                                <i class="bi bi-eye"></i>
                            </a>
                            @can('update', $ds)
                            <a href="{{ route('datasets.edit', $ds) }}"
                               class="btn btn-sm btn-outline-primary ms-1" title="Modifier">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @endcan
                            @can('delete', $ds)
                            <form method="POST" action="{{ route('datasets.destroy', $ds) }}"
                                  class="d-inline ms-1"
                                  onsubmit="return confirm('Supprimer ce jeu de données ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Supprimer">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endcan
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($datasets->hasPages())
        <div class="sig-card-body border-top pt-3">{{ $datasets->links() }}</div>
        @endif
        @endif
    </div>
</x-app-layout>
