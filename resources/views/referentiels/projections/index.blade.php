@php
    $title = 'Systèmes de coordonnées';
    $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Référentiels'],
        ['label' => 'Systèmes de coordonnées'],
    ];
@endphp

<x-app-layout>
    <div class="sig-page-header d-flex align-items-start justify-content-between flex-wrap gap-3">
        <div>
            <h1 class="sig-page-title"><i class="bi bi-crosshair me-2 text-ceeac"></i>Systèmes de Coordonnées de Référence</h1>
            <p class="sig-page-subtitle">Projections et systèmes géodésiques utilisés dans la plateforme</p>
        </div>
        @can('manage-settings')
        <a href="{{ route('referentiels.projections.create') }}" class="btn-ceeac">
            <i class="bi bi-plus-lg me-1"></i>Nouveau SRC
        </a>
        @endcan
    </div>

    {{-- Filtres --}}
    <form method="GET" class="mb-4">
        <div class="row g-2 align-items-end">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Rechercher par nom, code ou SRID…"
                       value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="type" class="form-select form-select-sm">
                    <option value="">Tous les types</option>
                    @foreach($types as $type)
                    <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-search me-1"></i>Filtrer
                </button>
                @if(request()->hasAny(['search', 'type']))
                <a href="{{ route('referentiels.projections.index') }}" class="btn btn-outline-secondary btn-sm ms-1">
                    <i class="bi bi-x-lg"></i>
                </a>
                @endif
            </div>
        </div>
    </form>

    <div class="sig-card">
        <div class="sig-card-body p-0">
            <table class="table table-hover mb-0" style="font-size:13px;">
                <thead class="table-light">
                    <tr>
                        <th style="padding-left:1.5rem;">SRID</th>
                        <th>Code / Nom</th>
                        <th>Type</th>
                        <th>Datum</th>
                        <th>Unité</th>
                        <th>Zone d'utilisation</th>
                        <th class="text-center">Défaut</th>
                        <th class="text-center">Statut</th>
                        <th style="padding-right:1.5rem;"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($crsList as $crs)
                    <tr>
                        <td style="padding-left:1.5rem;">
                            <code style="font-size:12px;color:#1A3A5C;font-weight:600;">{{ $crs->srid }}</code>
                        </td>
                        <td>
                            <a href="{{ route('referentiels.projections.show', $crs) }}" class="fw-semibold text-decoration-none">
                                {{ $crs->name }}
                            </a>
                            <div class="text-muted" style="font-size:11px;">{{ $crs->code }}</div>
                        </td>
                        <td><span class="badge bg-light text-dark border" style="font-size:10px;">{{ $crs->type ?? '—' }}</span></td>
                        <td class="text-muted">{{ $crs->datum ?? '—' }}</td>
                        <td class="text-muted">{{ $crs->unit ?? '—' }}</td>
                        <td class="text-muted" style="font-size:12px;">{{ Str::limit($crs->area_of_use ?? '—', 40) }}</td>
                        <td class="text-center">
                            @if($crs->is_default)
                            <i class="bi bi-star-fill text-warning" title="SRC par défaut"></i>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($crs->is_active)
                            <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:10px;">Actif</span>
                            @else
                            <span class="badge bg-secondary" style="font-size:10px;">Inactif</span>
                            @endif
                        </td>
                        <td class="text-end" style="padding-right:1.5rem;">
                            <div class="d-flex gap-1 justify-content-end">
                                <a href="{{ route('referentiels.projections.show', $crs) }}"
                                   class="btn btn-sm btn-outline-secondary" title="Voir"><i class="bi bi-eye"></i></a>
                                @can('manage-settings')
                                <a href="{{ route('referentiels.projections.edit', $crs) }}"
                                   class="btn btn-sm btn-outline-secondary" title="Modifier"><i class="bi bi-pencil"></i></a>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bi bi-crosshair fs-2 d-block mb-2 opacity-25"></i>
                            Aucun système de coordonnées trouvé.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($crsList->hasPages())
        <div class="sig-card-body border-top">
            {{ $crsList->withQueryString()->links() }}
        </div>
        @endif
    </div>
</x-app-layout>
