@php
    $title = 'Catégories de couches';
    $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Référentiels'],
        ['label' => 'Catégories de couches'],
    ];
@endphp

<x-app-layout>
    <div class="sig-page-header d-flex align-items-start justify-content-between flex-wrap gap-3">
        <div>
            <h1 class="sig-page-title"><i class="bi bi-folder-fill me-2 text-ceeac"></i>Catégories de couches</h1>
            <p class="sig-page-subtitle">Organisation des couches SIG par catégorie thématique</p>
        </div>
        @can('manage-settings')
        <a href="{{ route('referentiels.categories.create') }}" class="btn-ceeac">
            <i class="bi bi-plus-lg me-1"></i>Nouvelle catégorie
        </a>
        @endcan
    </div>

    {{-- Filtre domaine --}}
    <form method="GET" class="mb-4">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <span style="font-size:13px;font-weight:600;color:#6c757d;">Filtrer par domaine :</span>
            <a href="{{ route('referentiels.categories.index') }}"
               class="badge text-decoration-none {{ !request('domain_id') ? 'text-white' : 'bg-light text-dark border' }}"
               style="{{ !request('domain_id') ? 'background:#1A3A5C;' : '' }}font-size:11px;padding:5px 10px;">
                Tous
            </a>
            @foreach($domains as $domain)
            <a href="{{ route('referentiels.categories.index', ['domain_id' => $domain->id]) }}"
               class="badge text-decoration-none {{ request('domain_id') == $domain->id ? 'text-white' : 'bg-light text-dark border' }}"
               style="{{ request('domain_id') == $domain->id ? 'background:' . ($domain->color_hex ?? '#1A3A5C') . ';' : '' }}font-size:11px;padding:5px 10px;">
                {{ $domain->name }}
            </a>
            @endforeach
        </div>
    </form>

    <div class="sig-card">
        <div class="sig-card-body p-0">
            <table class="table table-hover mb-0" style="font-size:13px;">
                <thead class="table-light">
                    <tr>
                        <th style="padding-left:1.5rem;width:48px;"></th>
                        <th>Catégorie</th>
                        <th>Domaine</th>
                        <th>Parent</th>
                        <th class="text-center">Couches SIG</th>
                        <th class="text-center">Statut</th>
                        <th style="padding-right:1.5rem;"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $cat)
                    <tr>
                        <td style="padding-left:1.5rem;">
                            <i class="bi {{ $cat->icon ?? 'bi-folder' }} text-ceeac fs-5"></i>
                        </td>
                        <td>
                            <a href="{{ route('referentiels.categories.show', $cat) }}" class="fw-semibold text-decoration-none">
                                {{ $cat->name }}
                            </a>
                            @if($cat->name_en)
                            <div class="text-muted" style="font-size:11px;font-style:italic;">{{ $cat->name_en }}</div>
                            @endif
                            <span class="badge bg-light text-dark border" style="font-size:10px;">{{ $cat->code }}</span>
                        </td>
                        <td>
                            @if($cat->domain)
                            <a href="{{ route('referentiels.thematiques.show', $cat->domain) }}" class="text-decoration-none text-muted">
                                {{ $cat->domain->name }}
                            </a>
                            @else
                            <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            @if($cat->parent)
                            <a href="{{ route('referentiels.categories.show', $cat->parent) }}" class="text-decoration-none text-muted">
                                {{ $cat->parent->name }}
                            </a>
                            @else
                            <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="text-center fw-semibold text-ceeac">{{ $cat->layers_count }}</td>
                        <td class="text-center">
                            @if($cat->is_active)
                            <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:10px;">Actif</span>
                            @else
                            <span class="badge bg-secondary" style="font-size:10px;">Inactif</span>
                            @endif
                        </td>
                        <td class="text-end" style="padding-right:1.5rem;">
                            <div class="d-flex gap-1 justify-content-end">
                                <a href="{{ route('referentiels.categories.show', $cat) }}"
                                   class="btn btn-sm btn-outline-secondary" title="Voir">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @can('manage-settings')
                                <a href="{{ route('referentiels.categories.edit', $cat) }}"
                                   class="btn btn-sm btn-outline-secondary" title="Modifier">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-folder-x fs-2 d-block mb-2 opacity-25"></i>
                            Aucune catégorie trouvée.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
