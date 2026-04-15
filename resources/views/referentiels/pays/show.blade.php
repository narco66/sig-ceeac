@php
    $title = $country->name;
    $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Pays membres', 'url' => route('referentiels.pays.index')],
        ['label' => $country->name],
    ];
@endphp

<x-app-layout>
    {{-- Header --}}
    <div class="sig-page-header">
        <div class="d-flex align-items-center gap-3">
            <img src="https://flagcdn.com/48x36/{{ $country->iso2_lower }}.png"
                 alt="{{ $country->name }}" width="56" height="42"
                 onerror="this.style.display='none'"
                 style="border-radius:4px;box-shadow:0 2px 8px rgba(0,0,0,.18);">
            <div>
                <h1 class="sig-page-title mb-0">{{ $country->name }}</h1>
                @if($country->name_en && $country->name_en !== $country->name)
                <p class="sig-page-subtitle mb-0">{{ $country->name_en }}</p>
                @endif
            </div>
        </div>
        <a href="{{ route('referentiels.pays.index') }}" class="btn-ceeac-outline">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    {{-- KPIs --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="sig-stat-card">
                <div class="sig-stat-icon sig-stat-icon-blue"><i class="bi bi-diagram-3-fill"></i></div>
                <div class="sig-stat-info">
                    <div class="sig-stat-value">{{ number_format($stats['units_total']) }}</div>
                    <div class="sig-stat-label">Unités admin.</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="sig-stat-card">
                <div class="sig-stat-icon sig-stat-icon-purple"><i class="bi bi-building"></i></div>
                <div class="sig-stat-info">
                    <div class="sig-stat-value">{{ number_format($stats['orgs']) }}</div>
                    <div class="sig-stat-label">Organisations</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="sig-stat-card">
                <div class="sig-stat-icon sig-stat-icon-green"><i class="bi bi-layers-fill"></i></div>
                <div class="sig-stat-info">
                    <div class="sig-stat-value">{{ number_format($stats['layers']) }}</div>
                    <div class="sig-stat-label">Couches SIG</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="sig-stat-card">
                <div class="sig-stat-icon sig-stat-icon-teal"><i class="bi bi-database-fill"></i></div>
                <div class="sig-stat-info">
                    <div class="sig-stat-value">{{ number_format($stats['datasets']) }}</div>
                    <div class="sig-stat-label">Jeux de données</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">

            {{-- Identité du pays --}}
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-info-circle me-2 text-ceeac"></i>Informations générales</h6>
                </div>
                <div class="sig-card-body">
                    <div class="row g-3" style="font-size:13px;">
                        <div class="col-sm-6">
                            <table class="w-100">
                                <tr>
                                    <td class="text-muted pe-3 py-1" style="white-space:nowrap;width:130px;">Code ISO 2</td>
                                    <td><code>{{ $country->iso2 }}</code></td>
                                </tr>
                                <tr>
                                    <td class="text-muted pe-3 py-1">Code ISO 3</td>
                                    <td><code>{{ $country->iso3 }}</code></td>
                                </tr>
                                <tr>
                                    <td class="text-muted pe-3 py-1">Capitale</td>
                                    <td>{{ $country->capital ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted pe-3 py-1">Langue officielle</td>
                                    <td>{{ $country->official_language ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted pe-3 py-1">Indicatif</td>
                                    <td>{{ $country->phone_code ? '+' . $country->phone_code : '—' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-sm-6">
                            <table class="w-100">
                                <tr>
                                    <td class="text-muted pe-3 py-1" style="white-space:nowrap;width:130px;">Superficie</td>
                                    <td>{{ $country->area_km2 ? number_format($country->area_km2) . ' km²' : '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted pe-3 py-1">Population</td>
                                    <td>{{ $country->population ? number_format($country->population) . ' hab.' : '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted pe-3 py-1">Monnaie</td>
                                    <td>{{ $country->currency_code ? $country->currency_code . ($country->currency_name ? ' — ' . $country->currency_name : '') : '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted pe-3 py-1">Centroïde</td>
                                    <td>
                                        @if($country->centroid_lat && $country->centroid_lng)
                                        <code style="font-size:11px;">{{ number_format($country->centroid_lat, 4) }}, {{ number_format($country->centroid_lng, 4) }}</code>
                                        @else
                                        —
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Découpages administratifs (niveau 1) --}}
            @if($level1Units->isNotEmpty())
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title">
                        <i class="bi bi-diagram-3 me-2 text-ceeac"></i>
                        Découpage administratif (niveau 1)
                        <span class="ms-2 badge bg-light text-dark border" style="font-size:11px;">{{ $level1Units->count() }} unités</span>
                    </h6>
                    <a href="{{ route('referentiels.unites.index', ['country_id' => $country->id]) }}" style="font-size:12px;">
                        Tout voir <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="sig-card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size:13px;">
                            <thead style="background:#f8fafc;font-size:11px;text-transform:uppercase;letter-spacing:.5px;color:#6b7280;">
                                <tr>
                                    <th class="ps-4">Nom</th>
                                    <th>Code</th>
                                    <th>P-Code</th>
                                    <th>Niveau</th>
                                    <th class="pe-4">Population</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($level1Units as $unit)
                                <tr>
                                    <td class="ps-4">
                                        <a href="{{ route('referentiels.unites.show', $unit) }}" class="fw-semibold text-decoration-none" style="color:var(--ceeac-blue-dark);">
                                            {{ $unit->name }}
                                        </a>
                                        @if($unit->name_local && $unit->name_local !== $unit->name)
                                        <div class="text-muted" style="font-size:11px;">{{ $unit->name_local }}</div>
                                        @endif
                                    </td>
                                    <td><code style="font-size:11px;">{{ $unit->code ?? '—' }}</code></td>
                                    <td><code style="font-size:11px;">{{ $unit->pcode ?? '—' }}</code></td>
                                    <td class="text-muted">{{ $unit->level?->name ?? '—' }}</td>
                                    <td class="pe-4 text-muted">{{ $unit->population ? number_format($unit->population) : '—' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

        </div>

        <div class="col-lg-4">

            {{-- Niveaux administratifs --}}
            @if($country->administrativeLevels->isNotEmpty())
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-list-ol me-2 text-ceeac"></i>Niveaux administratifs</h6>
                </div>
                <div class="sig-card-body p-0">
                    <ul class="list-group list-group-flush">
                        @foreach($country->administrativeLevels as $lvl)
                        <li class="list-group-item px-4 py-2 d-flex align-items-center gap-3" style="font-size:13px;">
                            <span class="badge bg-light text-dark border fw-bold" style="min-width:28px;">{{ $lvl->level }}</span>
                            <span>{{ $lvl->name }}</span>
                            @if($lvl->name_local && $lvl->name_local !== $lvl->name)
                            <span class="text-muted ms-auto" style="font-size:11px;">{{ $lvl->name_local }}</span>
                            @endif
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            {{-- Organisations --}}
            @if($country->organisations->isNotEmpty())
            <div class="sig-card">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-building me-2 text-ceeac"></i>Organisations ({{ $stats['orgs'] }})</h6>
                    @if($stats['orgs'] > 20)
                    <a href="{{ route('organisations.index') }}" style="font-size:12px;">Tout voir</a>
                    @endif
                </div>
                <div class="sig-card-body p-0">
                    <ul class="list-group list-group-flush">
                        @foreach($country->organisations as $org)
                        <li class="list-group-item px-4 py-2" style="font-size:13px;">
                            <a href="{{ route('organisations.show', $org) }}" class="fw-semibold text-decoration-none" style="color:var(--ceeac-blue-dark);">
                                {{ $org->acronym ?? $org->name }}
                            </a>
                            @if($org->acronym)
                            <div class="text-muted" style="font-size:11px;">{{ $org->name }}</div>
                            @endif
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

        </div>
    </div>
</x-app-layout>
