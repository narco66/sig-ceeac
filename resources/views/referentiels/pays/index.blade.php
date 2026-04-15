@php
    $title = 'Pays membres';
    $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Référentiels'],
        ['label' => 'Pays membres'],
    ];
@endphp

<x-app-layout>
    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-flag-fill me-2 text-ceeac"></i>États membres de la CEEAC
            </h1>
            <p class="sig-page-subtitle">
                {{ $countries->count() }} pays membres · Communauté Économique des États de l'Afrique Centrale
            </p>
        </div>
    </div>

    <div class="row g-4">
        @foreach($countries as $country)
        <div class="col-12 col-md-6 col-xl-4">
            <a href="{{ route('referentiels.pays.show', $country) }}" class="text-decoration-none">
                <div class="sig-card h-100 p-0 overflow-hidden" style="transition:box-shadow .2s;">

                    {{-- Header coloré --}}
                    <div style="background:linear-gradient(135deg,var(--ceeac-blue-dark) 0%,var(--ceeac-blue) 100%);padding:16px 18px;display:flex;align-items:center;gap:14px;">
                        <img src="https://flagcdn.com/48x36/{{ $country->iso2_lower }}.png"
                             alt="{{ $country->name }}"
                             width="48" height="36"
                             onerror="this.style.display='none'"
                             style="border-radius:3px;box-shadow:0 2px 6px rgba(0,0,0,.3);flex-shrink:0;">
                        <div>
                            <div style="font-size:16px;font-weight:700;color:#fff;">{{ $country->name }}</div>
                            @if($country->name_en && $country->name_en !== $country->name)
                            <div style="font-size:11.5px;color:rgba(255,255,255,.7);">{{ $country->name_en }}</div>
                            @endif
                            <div style="font-size:11px;color:rgba(255,255,255,.6);margin-top:1px;">
                                {{ $country->iso2 }} · {{ $country->iso3 }}
                            </div>
                        </div>
                    </div>

                    {{-- Body --}}
                    <div class="sig-card-body">
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <div class="p-2 bg-light rounded text-center">
                                    <div style="font-size:13px;font-weight:700;color:var(--ceeac-blue);">
                                        {{ $country->capital ?? '—' }}
                                    </div>
                                    <div class="text-muted" style="font-size:10.5px;">Capitale</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2 bg-light rounded text-center">
                                    <div style="font-size:13px;font-weight:700;color:var(--ceeac-blue);">
                                        {{ $country->currency_code ?? '—' }}
                                    </div>
                                    <div class="text-muted" style="font-size:10.5px;">Monnaie</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-3" style="font-size:12px;color:#374151;">
                            <div>
                                <i class="bi bi-people text-ceeac me-1"></i>
                                @if($country->population)
                                {{ number_format($country->population / 1e6, 1) }} M hab.
                                @else
                                <span class="text-muted">—</span>
                                @endif
                            </div>
                            <div>
                                <i class="bi bi-aspect-ratio text-ceeac me-1"></i>
                                @if($country->area_km2)
                                {{ number_format($country->area_km2) }} km²
                                @else
                                <span class="text-muted">—</span>
                                @endif
                            </div>
                        </div>

                        <div class="mt-3 pt-3 border-top d-flex gap-3" style="font-size:11.5px;color:#6b7280;">
                            <span><i class="bi bi-diagram-3 me-1"></i>{{ $country->administrative_units_count }} unités admin.</span>
                            <span><i class="bi bi-building me-1"></i>{{ $country->organisations_count }} orgs</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</x-app-layout>
