<x-app-layout>
    @php $title = $q ? "Recherche : {$q}" : 'Recherche globale'; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Recherche'],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-search me-2 text-ceeac"></i>Recherche globale
            </h1>
            @if($q)
            <p class="sig-page-subtitle">
                {{ $total }} résultat{{ $total > 1 ? 's' : '' }} pour
                <strong>« {{ $q }} »</strong>
            </p>
            @endif
        </div>
    </div>

    {{-- Barre de recherche --}}
    <div class="sig-card mb-4">
        <div class="sig-card-body">
            <form method="GET" action="{{ route('search') }}" class="d-flex gap-2">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="search" name="q" value="{{ $q }}"
                           class="form-control border-start-0 ps-0"
                           placeholder="Rechercher des couches, datasets, documents, projets…"
                           autofocus autocomplete="off"
                           style="font-size:15px;">
                </div>
                <button type="submit" class="btn-ceeac px-4">Rechercher</button>
            </form>
        </div>
    </div>

    @if(!$q)
    {{-- État vide --}}
    <div class="text-center py-5 text-muted">
        <i class="bi bi-search fs-1 d-block mb-3 opacity-25"></i>
        <p class="fw-semibold mb-1">Saisissez au moins 2 caractères</p>
        <p style="font-size:13px;">La recherche porte sur les couches SIG, datasets, documents et projets.</p>
    </div>

    @elseif($total === 0)
    {{-- Aucun résultat --}}
    <div class="text-center py-5 text-muted">
        <i class="bi bi-file-earmark-x fs-1 d-block mb-3 opacity-25"></i>
        <p class="fw-semibold mb-1">Aucun résultat pour « {{ $q }} »</p>
        <p style="font-size:13px;">Essayez avec d'autres mots-clés ou vérifiez l'orthographe.</p>
    </div>

    @else
    {{-- Résultats par type --}}
    @php
        $sections = [
            'layers'    => ['label' => 'Couches SIG',  'icon' => 'bi-layers-fill',      'color' => 'primary', 'route' => 'layers.index'],
            'datasets'  => ['label' => 'Datasets',     'icon' => 'bi-database-fill',    'color' => 'success', 'route' => 'datasets.index'],
            'documents' => ['label' => 'Documents',    'icon' => 'bi-file-earmark-fill','color' => 'warning', 'route' => 'documents.index'],
            'projects'  => ['label' => 'Projets',      'icon' => 'bi-kanban-fill',      'color' => 'info',    'route' => 'projects.index'],
        ];
    @endphp

    <div class="row g-4">
        @foreach($sections as $key => $section)
        @php $items = $results[$key] ?? collect(); @endphp
        @if($items->isNotEmpty())
        <div class="col-lg-6">
            <div class="sig-card h-100">
                <div class="sig-card-header d-flex align-items-center justify-content-between">
                    <h6 class="sig-card-title mb-0">
                        <i class="bi {{ $section['icon'] }} me-2 text-{{ $section['color'] }}"></i>
                        {{ $section['label'] }}
                        <span class="badge bg-{{ $section['color'] }} ms-1" style="font-size:10px;">
                            {{ $items->count() }}
                        </span>
                    </h6>
                    <a href="{{ route($section['route']) }}?search={{ urlencode($q) }}"
                       style="font-size:11px;" class="text-muted">
                        Voir tout <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="list-group list-group-flush">
                    @foreach($items as $item)
                    <a href="{{ $item['url'] }}"
                       class="list-group-item list-group-item-action px-4 py-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="badge bg-{{ $item['color'] }} flex-shrink-0"
                                  style="width:32px;height:32px;display:flex;align-items:center;
                                         justify-content:center;border-radius:50%;font-size:13px;">
                                <i class="bi {{ $item['icon'] }}"></i>
                            </span>
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-semibold text-truncate" style="font-size:13px;color:var(--ceeac-blue-dark);">
                                    {!! preg_replace('/(' . preg_quote(e($q), '/') . ')/iu',
                                        '<mark class="px-0" style="background:#fef08a;">$1</mark>',
                                        e($item['title'])) !!}
                                </div>
                                <div class="text-muted" style="font-size:11px;">
                                    {{ $item['subtitle'] }}
                                    @if(!empty($item['status']))
                                    <span class="ms-2">·</span>
                                    @php
                                        $statusCfg = config('sig.workflow.statuses.' . $item['status'], []);
                                    @endphp
                                    <span class="badge bg-{{ $statusCfg['color'] ?? 'secondary' }} ms-1"
                                          style="font-size:9px;padding:2px 5px;">
                                        {{ $statusCfg['label'] ?? $item['status'] }}
                                    </span>
                                    @endif
                                </div>
                            </div>
                            <i class="bi bi-chevron-right text-muted flex-shrink-0" style="font-size:11px;"></i>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
        @endforeach
    </div>
    @endif

</x-app-layout>
