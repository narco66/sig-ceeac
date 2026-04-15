<x-app-layout>
    @php $title = 'Organisations'; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Référentiels'],
        ['label' => 'Organisations'],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-building me-2 text-ceeac"></i>Organisations
            </h1>
            <p class="sig-page-subtitle">Organisations et institutions membres de la CEEAC</p>
        </div>
        @can('create', App\Models\Organisation::class)
        <a href="{{ route('organisations.create') }}" class="btn-ceeac">
            <i class="bi bi-plus-circle"></i> Nouvelle organisation
        </a>
        @endcan
    </div>

    {{-- Filtres --}}
    <div class="sig-card mb-4">
        <div class="sig-card-body">
            <form method="GET" action="{{ route('organisations.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold" style="font-size:12px;">Recherche</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control"
                               placeholder="Nom, sigle, ville…" value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label fw-semibold" style="font-size:12px;">Type</label>
                    <select name="type" class="form-select">
                        <option value="">Tous</option>
                        @foreach($types as $val => $label)
                            <option value="{{ $val }}" @selected(request('type') === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label fw-semibold" style="font-size:12px;">Pays</label>
                    <select name="country_id" class="form-select">
                        <option value="">Tous</option>
                        @foreach($countries as $c)
                            <option value="{{ $c->id }}" @selected(request('country_id') == $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" name="inactive" value="1"
                               id="inactive" @checked(request('inactive'))>
                        <label class="form-check-label" for="inactive" style="font-size:13px;">Inactives</label>
                    </div>
                </div>
                <div class="col-6 col-md-1">
                    <button type="submit" class="btn-ceeac w-100"><i class="bi bi-funnel-fill"></i></button>
                </div>
            </form>
        </div>
    </div>

    {{-- Tableau --}}
    <div class="sig-card">
        <div class="sig-card-header">
            <h6 class="sig-card-title">
                <i class="bi bi-table me-2 text-ceeac"></i>
                {{ $organisations->total() }} organisation{{ $organisations->total() > 1 ? 's' : '' }}
            </h6>
        </div>

        @if($organisations->isEmpty())
        <div class="sig-card-body text-center py-5 text-muted">
            <i class="bi bi-building fs-1 d-block mb-3 opacity-25"></i>
            <p class="mb-0 fw-semibold">Aucune organisation trouvée</p>
        </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size:13px;">
                <thead style="background:#f8fafc;font-size:11.5px;text-transform:uppercase;letter-spacing:.5px;color:#6b7280;">
                    <tr>
                        <th class="ps-4">Organisation</th>
                        <th>Type</th>
                        <th>Pays</th>
                        <th>Ville</th>
                        <th>Statut</th>
                        <th class="pe-4 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($organisations as $org)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold" style="color:var(--ceeac-blue-dark);">{{ $org->name }}</div>
                            @if($org->acronym)
                            <div class="text-muted" style="font-size:11px;font-family:monospace;">{{ $org->acronym }}</div>
                            @endif
                            @if($org->parent)
                            <div class="text-muted" style="font-size:11px;">
                                <i class="bi bi-diagram-2"></i> {{ $org->parent->name }}
                            </div>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $types[$org->type] ?? $org->type }}</span>
                        </td>
                        <td>{{ $org->country?->name ?? '—' }}</td>
                        <td>{{ $org->city ?? '—' }}</td>
                        <td>
                            @if($org->is_active)
                                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('organisations.show', $org) }}"
                               class="btn btn-sm btn-outline-secondary" title="Voir">
                                <i class="bi bi-eye"></i>
                            </a>
                            @can('update', $org)
                            <a href="{{ route('organisations.edit', $org) }}"
                               class="btn btn-sm btn-outline-primary ms-1" title="Modifier">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @endcan
                            @can('delete', $org)
                            <form method="POST" action="{{ route('organisations.destroy', $org) }}"
                                  class="d-inline ms-1"
                                  onsubmit="return confirm('Supprimer cette organisation ?')">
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
        @if($organisations->hasPages())
        <div class="sig-card-body border-top pt-3">{{ $organisations->links() }}</div>
        @endif
        @endif
    </div>
</x-app-layout>
