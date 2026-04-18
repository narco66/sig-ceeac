<x-app-layout>
    @php $title = 'Couches SIG'; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Couches SIG'],
    ]; @endphp

    {{-- ── En-tête page ── --}}
    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-layers-fill me-2 text-ceeac"></i>Couches SIG
            </h1>
            <p class="sig-page-subtitle">Catalogue des couches cartographiques de la CEEAC</p>
        </div>
        @can('create', App\Models\SigLayer::class)
        <a href="{{ route('layers.create') }}" class="btn-ceeac">
            <i class="bi bi-plus-circle"></i> Nouvelle couche
        </a>
        @endcan
    </div>

    {{-- ── Filtres ── --}}
    <div class="sig-card mb-4">
        <div class="sig-card-body">
            <form method="GET" action="{{ route('layers.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold" style="font-size:12px;">Recherche</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control"
                               placeholder="Nom, code, description…"
                               value="{{ request('search') }}">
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
                <div class="col-6 col-md-3">
                    <label class="form-label fw-semibold" style="font-size:12px;">Catégorie</label>
                    <select name="category_id" class="form-select">
                        <option value="">Toutes</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label fw-semibold" style="font-size:12px;">Géométrie</label>
                    <select name="geometry_type" class="form-select">
                        <option value="">Tous</option>
                        @foreach($geometryTypes as $gt)
                            <option value="{{ $gt }}" @selected(request('geometry_type') === $gt)>{{ $gt }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-1">
                    <button type="submit" class="btn-ceeac w-100">
                        <i class="bi bi-funnel-fill"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ── Tableau ── --}}
    <div class="sig-card">
        <div class="sig-card-header">
            <h6 class="sig-card-title">
                <i class="bi bi-table me-2 text-ceeac"></i>
                {{ $layers->total() }} couche{{ $layers->total() > 1 ? 's' : '' }}
            </h6>
            <div class="d-flex gap-2 align-items-center">
                <span class="text-muted" style="font-size:12px;">Page {{ $layers->currentPage() }} / {{ $layers->lastPage() }}</span>
                @can('viewAny', App\Models\SigLayer::class)
                <a href="{{ route('layers.export', request()->only(['status','category_id','geometry_type','search'])) }}"
                   class="btn btn-sm btn-outline-success ms-2" title="Exporter en Excel">
                    <i class="bi bi-file-earmark-excel me-1"></i>Excel
                </a>
                @endcan
            </div>
        </div>

        @if($layers->isEmpty())
        <div class="sig-card-body text-center py-5 text-muted">
            <i class="bi bi-layers fs-1 d-block mb-3 opacity-25"></i>
            <p class="mb-1 fw-semibold">Aucune couche SIG trouvée</p>
            <p style="font-size:13px;">Modifiez vos filtres ou créez une nouvelle couche.</p>
            @can('create', App\Models\SigLayer::class)
            <a href="{{ route('layers.create') }}" class="btn-ceeac mt-2">
                <i class="bi bi-plus-circle"></i> Créer une couche
            </a>
            @endcan
        </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size:13px;">
                <thead style="background:#f8fafc;font-size:11.5px;text-transform:uppercase;letter-spacing:.5px;color:#6b7280;">
                    <tr>
                        <th class="ps-4">Code / Nom</th>
                        <th>Catégorie</th>
                        <th>Type</th>
                        <th>Statut</th>
                        <th>Accès</th>
                        <th>Propriétaire</th>
                        <th>Mise à jour</th>
                        <th class="pe-4 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($layers as $layer)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold" style="color:var(--ceeac-blue-dark);">{{ $layer->name }}</div>
                            <div class="text-muted" style="font-size:11px;font-family:monospace;">{{ $layer->code }}</div>
                        </td>
                        <td>
                            @if($layer->category)
                                <span class="badge bg-light text-dark border">{{ $layer->category->name }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border" style="font-family:monospace;font-size:10px;">
                                {{ $layer->geometry_type }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $layer->statusColor() }}">
                                <i class="bi {{ $layer->statusIcon() }} me-1"></i>{{ $layer->statusLabel() }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                @if($layer->is_public)
                                    <span class="badge bg-info" title="Publique"><i class="bi bi-globe"></i></span>
                                @endif
                                @if($layer->is_downloadable)
                                    <span class="badge bg-success" title="Téléchargeable"><i class="bi bi-download"></i></span>
                                @endif
                                @if($layer->on_geoserver)
                                    <span class="badge bg-primary" title="Publié GeoServer"><i class="bi bi-cloud-check"></i></span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <span class="text-muted">{{ $layer->owner?->name ?? '—' }}</span>
                        </td>
                        <td>
                            <span class="text-muted">{{ $layer->updated_at->diffForHumans() }}</span>
                        </td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('layers.show', $layer) }}"
                               class="btn btn-sm btn-outline-secondary" title="Voir">
                                <i class="bi bi-eye"></i>
                            </a>
                            @can('update', $layer)
                            <a href="{{ route('layers.edit', $layer) }}"
                               class="btn btn-sm btn-outline-primary ms-1" title="Modifier">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @endcan
                            @can('delete', $layer)
                            <form method="POST" action="{{ route('layers.destroy', $layer) }}"
                                  class="d-inline ms-1"
                                  onsubmit="return confirm('Supprimer cette couche ?')">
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

        @if($layers->hasPages())
        <div class="sig-card-body border-top pt-3">
            {{ $layers->links() }}
        </div>
        @endif
        @endif
    </div>

</x-app-layout>
