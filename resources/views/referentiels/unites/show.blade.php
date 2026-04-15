@php
    $title = $unit->name;
    $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Unités admin.', 'url' => route('referentiels.unites.index')],
        ['label' => $unit->country?->name ?? '', 'url' => $unit->country ? route('referentiels.pays.show', $unit->country) : '#'],
        ['label' => $unit->name],
    ];
@endphp

<x-app-layout>
    <div class="sig-page-header">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                @if($unit->country)
                <img src="https://flagcdn.com/20x15/{{ $unit->country->iso2_lower }}.png"
                     width="20" height="15"
                     onerror="this.style.display='none'"
                     style="border-radius:2px;">
                <span class="text-muted" style="font-size:13px;">{{ $unit->country->name }}</span>
                @if($unit->level)
                <span class="text-muted">·</span>
                <span class="badge bg-light text-dark border" style="font-size:11px;">
                    Niveau {{ $unit->level->level }} — {{ $unit->level->name }}
                </span>
                @endif
                @endif
            </div>
            <h1 class="sig-page-title">
                <i class="bi bi-geo-alt-fill me-2 text-ceeac"></i>{{ $unit->name }}
            </h1>
            @if($unit->name_local && $unit->name_local !== $unit->name)
            <p class="sig-page-subtitle">{{ $unit->name_local }}</p>
            @endif
        </div>
        <a href="{{ route('referentiels.unites.index', ['country_id' => $unit->country_id]) }}" class="btn-ceeac-outline">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    {{-- Chemin hiérarchique --}}
    @if($ancestors->isNotEmpty())
    <div class="sig-card mb-4">
        <div class="sig-card-body py-2 px-4">
            <div class="d-flex align-items-center gap-2 flex-wrap" style="font-size:13px;">
                <i class="bi bi-diagram-3 text-muted me-1"></i>
                @if($unit->country)
                <a href="{{ route('referentiels.pays.show', $unit->country) }}"
                   class="text-decoration-none" style="color:var(--ceeac-blue);">
                    {{ $unit->country->name }}
                </a>
                @endif
                @foreach($ancestors as $anc)
                <i class="bi bi-chevron-right text-muted" style="font-size:10px;"></i>
                <a href="{{ route('referentiels.unites.show', $anc) }}"
                   class="text-decoration-none" style="color:var(--ceeac-blue);">
                    {{ $anc->name }}
                    @if($anc->level)
                    <span class="text-muted" style="font-size:10.5px;">(N{{ $anc->level->level }})</span>
                    @endif
                </a>
                @endforeach
                <i class="bi bi-chevron-right text-muted" style="font-size:10px;"></i>
                <strong style="color:var(--ceeac-blue-dark);">{{ $unit->name }}</strong>
            </div>
        </div>
    </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-6">

            {{-- Fiche --}}
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-info-circle me-2 text-ceeac"></i>Informations</h6>
                </div>
                <div class="sig-card-body">
                    <table class="w-100" style="font-size:13px;">
                        <tr>
                            <td class="text-muted py-1 pe-4" style="white-space:nowrap;width:140px;">Code</td>
                            <td><code style="font-size:12px;">{{ $unit->code ?? '—' }}</code></td>
                        </tr>
                        <tr>
                            <td class="text-muted py-1">P-Code</td>
                            <td><code style="font-size:12px;">{{ $unit->pcode ?? '—' }}</code></td>
                        </tr>
                        <tr>
                            <td class="text-muted py-1">Niveau</td>
                            <td>
                                @if($unit->level)
                                <span class="badge bg-light text-dark border" style="font-size:11px;">
                                    Niveau {{ $unit->level->level }} — {{ $unit->level->name }}
                                </span>
                                @else
                                —
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted py-1">Unité parente</td>
                            <td>
                                @if($unit->parent)
                                <a href="{{ route('referentiels.unites.show', $unit->parent) }}"
                                   class="text-decoration-none" style="color:var(--ceeac-blue);">
                                    {{ $unit->parent->name }}
                                </a>
                                @else
                                <span class="text-muted">—</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted py-1">Superficie</td>
                            <td>{{ $unit->area_km2 ? number_format($unit->area_km2) . ' km²' : '—' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted py-1">Population</td>
                            <td>
                                {{ $unit->population ? number_format($unit->population) . ' hab.' : '—' }}
                                @if($unit->population_year)
                                <span class="text-muted" style="font-size:11px;">({{ $unit->population_year }})</span>
                                @endif
                            </td>
                        </tr>
                        @if($unit->centroid_lat && $unit->centroid_lng)
                        <tr>
                            <td class="text-muted py-1">Centroïde</td>
                            <td><code style="font-size:11px;">{{ number_format($unit->centroid_lat, 5) }}, {{ number_format($unit->centroid_lng, 5) }}</code></td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>

        </div>

        <div class="col-lg-6">

            {{-- Sous-unités --}}
            <div class="sig-card">
                <div class="sig-card-header">
                    <h6 class="sig-card-title">
                        <i class="bi bi-diagram-2 me-2 text-ceeac"></i>
                        Sous-unités
                        <span class="ms-2 badge bg-light text-dark border" style="font-size:11px;">{{ $children->count() }}</span>
                    </h6>
                </div>
                @if($children->isEmpty())
                <div class="sig-card-body text-center text-muted py-4" style="font-size:13px;">
                    <i class="bi bi-diagram-2 fs-3 d-block mb-2 opacity-25"></i>
                    Aucune sous-unité
                </div>
                @else
                <div class="sig-card-body p-0">
                    <ul class="list-group list-group-flush" style="max-height:400px;overflow-y:auto;">
                        @foreach($children as $child)
                        <li class="list-group-item px-4 py-2 d-flex align-items-center gap-3" style="font-size:13px;">
                            <i class="bi bi-geo-alt text-muted flex-shrink-0"></i>
                            <div class="flex-grow-1">
                                <a href="{{ route('referentiels.unites.show', $child) }}"
                                   class="fw-semibold text-decoration-none"
                                   style="color:var(--ceeac-blue-dark);">
                                    {{ $child->name }}
                                </a>
                                @if($child->level)
                                <span class="text-muted ms-2" style="font-size:11px;">N{{ $child->level->level }}</span>
                                @endif
                                @if($child->name_local && $child->name_local !== $child->name)
                                <div class="text-muted" style="font-size:11px;">{{ $child->name_local }}</div>
                                @endif
                            </div>
                            @if($child->population)
                            <span class="text-muted flex-shrink-0" style="font-size:11px;">{{ number_format($child->population) }} hab.</span>
                            @endif
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
