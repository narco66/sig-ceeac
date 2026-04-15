@php
    $title = 'Unités administratives';
    $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Référentiels'],
        ['label' => 'Unités administratives'],
    ];
@endphp

<x-app-layout>
    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-diagram-3-fill me-2 text-ceeac"></i>Unités administratives
            </h1>
            <p class="sig-page-subtitle">Découpage territorial des États membres de la CEEAC</p>
        </div>
    </div>

    {{-- Filtres --}}
    <div class="sig-card mb-4">
        <div class="sig-card-body">
            <form method="GET" action="{{ route('referentiels.unites.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-3">
                    <label class="form-label fw-semibold" style="font-size:12px;">Pays</label>
                    <select name="country_id" class="form-select form-select-sm">
                        <option value="">Tous les pays</option>
                        @foreach($countries as $c)
                        <option value="{{ $c->id }}" @selected(request('country_id') == $c->id)>
                            {{ $c->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label fw-semibold" style="font-size:12px;">Niveau administratif</label>
                    <select name="level_id" class="form-select form-select-sm">
                        <option value="">Tous les niveaux</option>
                        @foreach($levels as $lvl)
                        <option value="{{ $lvl->id }}" @selected(request('level_id') == $lvl->id)>
                            Niveau {{ $lvl->level }} — {{ $lvl->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold" style="font-size:12px;">Recherche</label>
                    <input type="text" name="search" class="form-control form-control-sm"
                           placeholder="Nom, code, P-code…"
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn-ceeac flex-grow-1">
                        <i class="bi bi-search"></i> Filtrer
                    </button>
                    @if(request()->hasAny(['country_id', 'level_id', 'search']))
                    <a href="{{ route('referentiels.unites.index') }}" class="btn-ceeac-outline" title="Effacer">
                        <i class="bi bi-x-lg"></i>
                    </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Tableau --}}
    <div class="sig-card">
        <div class="sig-card-header">
            <h6 class="sig-card-title">
                <i class="bi bi-list-ul me-2 text-ceeac"></i>
                {{ $units->total() }} unité{{ $units->total() > 1 ? 's' : '' }}
            </h6>
            <span class="text-muted" style="font-size:12px;">Page {{ $units->currentPage() }}/{{ $units->lastPage() }}</span>
        </div>

        @if($units->isEmpty())
        <div class="sig-card-body text-center py-5 text-muted">
            <i class="bi bi-diagram-3 fs-1 d-block mb-3 opacity-25"></i>
            <p class="fw-semibold mb-0">Aucune unité trouvée</p>
        </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size:13px;">
                <thead style="background:#f8fafc;font-size:11px;text-transform:uppercase;letter-spacing:.5px;color:#6b7280;">
                    <tr>
                        <th class="ps-4">Nom</th>
                        <th>Pays</th>
                        <th>Niveau</th>
                        <th>Code</th>
                        <th>Unité parente</th>
                        <th>Superficie</th>
                        <th class="pe-4">Population</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($units as $unit)
                    <tr>
                        <td class="ps-4">
                            <a href="{{ route('referentiels.unites.show', $unit) }}"
                               class="fw-semibold text-decoration-none"
                               style="color:var(--ceeac-blue-dark);">
                                {{ $unit->name }}
                            </a>
                            @if($unit->name_local && $unit->name_local !== $unit->name)
                            <div class="text-muted" style="font-size:11px;">{{ $unit->name_local }}</div>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="https://flagcdn.com/16x12/{{ $unit->country->iso2_lower }}.png"
                                     width="16" height="12"
                                     onerror="this.style.display='none'"
                                     style="border-radius:1px;">
                                <span>{{ $unit->country?->name ?? '—' }}</span>
                            </div>
                        </td>
                        <td>
                            @if($unit->level)
                            <span class="badge bg-light text-dark border" style="font-size:10.5px;">
                                N{{ $unit->level->level }} — {{ $unit->level->name }}
                            </span>
                            @else
                            <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            @if($unit->code || $unit->pcode)
                            <code style="font-size:11px;">{{ $unit->pcode ?? $unit->code }}</code>
                            @else
                            <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="text-muted">
                            @if($unit->parent)
                            <a href="{{ route('referentiels.unites.show', $unit->parent) }}"
                               class="text-decoration-none text-muted">
                                {{ $unit->parent->name }}
                            </a>
                            @else
                            <span>—</span>
                            @endif
                        </td>
                        <td class="text-muted">
                            {{ $unit->area_km2 ? number_format($unit->area_km2) . ' km²' : '—' }}
                        </td>
                        <td class="pe-4 text-muted">
                            {{ $unit->population ? number_format($unit->population) : '—' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($units->hasPages())
        <div class="sig-card-body border-top pt-3">{{ $units->links() }}</div>
        @endif
        @endif
    </div>
</x-app-layout>
