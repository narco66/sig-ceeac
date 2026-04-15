<x-app-layout>
    @php $title = 'Documents'; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Documents'],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-file-earmark-fill me-2 text-ceeac"></i>Bibliothèque documentaire
            </h1>
            <p class="sig-page-subtitle">Rapports, cartes, guides et ressources de la CEEAC</p>
        </div>
        @can('create', App\Models\Document::class)
        <a href="{{ route('documents.create') }}" class="btn-ceeac">
            <i class="bi bi-plus-circle"></i> Ajouter un document
        </a>
        @endcan
    </div>

    {{-- Filtres --}}
    <div class="sig-card mb-4">
        <div class="sig-card-body">
            <form method="GET" action="{{ route('documents.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold" style="font-size:12px;">Recherche</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control"
                               placeholder="Titre, référence, auteur…" value="{{ request('search') }}">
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
                    <label class="form-label fw-semibold" style="font-size:12px;">Type</label>
                    <select name="type" class="form-select">
                        <option value="">Tous</option>
                        @foreach($types as $val => $label)
                            <option value="{{ $val }}" @selected(request('type') === $val)>{{ $label }}</option>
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
                    <button type="submit" class="btn-ceeac w-100">
                        <i class="bi bi-funnel-fill"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Liste --}}
    <div class="sig-card">
        <div class="sig-card-header">
            <h6 class="sig-card-title">
                <i class="bi bi-files me-2 text-ceeac"></i>
                {{ $documents->total() }} document{{ $documents->total() > 1 ? 's' : '' }}
            </h6>
            <span class="text-muted" style="font-size:12px;">Page {{ $documents->currentPage() }} / {{ $documents->lastPage() }}</span>
        </div>

        @if($documents->isEmpty())
        <div class="sig-card-body text-center py-5 text-muted">
            <i class="bi bi-file-earmark fs-1 d-block mb-3 opacity-25"></i>
            <p class="mb-1 fw-semibold">Aucun document trouvé</p>
            @can('create', App\Models\Document::class)
            <a href="{{ route('documents.create') }}" class="btn-ceeac mt-2">
                <i class="bi bi-plus-circle"></i> Ajouter
            </a>
            @endcan
        </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size:13px;">
                <thead style="background:#f8fafc;font-size:11.5px;text-transform:uppercase;letter-spacing:.5px;color:#6b7280;">
                    <tr>
                        <th class="ps-4">Titre / Référence</th>
                        <th>Type</th>
                        <th>Accès</th>
                        <th>Statut</th>
                        <th>Taille</th>
                        <th>Ajouté</th>
                        <th class="pe-4 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($documents as $doc)
                    @php $at = $accessTypes[$doc->access_type] ?? ['label' => $doc->access_type, 'color' => 'secondary', 'icon' => 'bi-lock']; @endphp
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold" style="color:var(--ceeac-blue-dark);">{{ Str::limit($doc->title, 55) }}</div>
                            @if($doc->reference)
                            <div class="text-muted" style="font-size:11px;font-family:monospace;">{{ $doc->reference }}</div>
                            @endif
                            @if($doc->author)
                            <div class="text-muted" style="font-size:11px;"><i class="bi bi-person me-1"></i>{{ $doc->author }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $types[$doc->type] ?? $doc->type }}</span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $at['color'] }}">
                                <i class="bi {{ $at['icon'] }} me-1"></i>{{ $at['label'] }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $doc->statusColor() }}">
                                <i class="bi {{ $doc->statusIcon() }} me-1"></i>{{ $doc->statusLabel() }}
                            </span>
                        </td>
                        <td class="text-muted">
                            @if($doc->file_size_bytes)
                                {{ $doc->file_size_label }}
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="text-muted">{{ $doc->created_at->diffForHumans() }}</td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('documents.show', $doc) }}"
                               class="btn btn-sm btn-outline-secondary" title="Voir">
                                <i class="bi bi-eye"></i>
                            </a>
                            @can('download', $doc)
                            @if($doc->file_path)
                            <a href="{{ route('documents.download', $doc) }}"
                               class="btn btn-sm btn-outline-success ms-1" title="Télécharger">
                                <i class="bi bi-download"></i>
                            </a>
                            @endif
                            @endcan
                            @can('update', $doc)
                            <a href="{{ route('documents.edit', $doc) }}"
                               class="btn btn-sm btn-outline-primary ms-1" title="Modifier">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @endcan
                            @can('delete', $doc)
                            <form method="POST" action="{{ route('documents.destroy', $doc) }}"
                                  class="d-inline ms-1"
                                  onsubmit="return confirm('Supprimer ce document ?')">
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
        @if($documents->hasPages())
        <div class="sig-card-body border-top pt-3">{{ $documents->links() }}</div>
        @endif
        @endif
    </div>
</x-app-layout>
