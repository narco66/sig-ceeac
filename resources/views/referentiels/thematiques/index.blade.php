@php
    $title = 'Domaines thématiques';
    $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Référentiels'],
        ['label' => 'Domaines thématiques'],
    ];
@endphp

<x-app-layout>
    <div class="sig-page-header d-flex align-items-start justify-content-between flex-wrap gap-3">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-tags-fill me-2 text-ceeac"></i>Domaines thématiques
            </h1>
            <p class="sig-page-subtitle">Classification thématique des données géospatiales CEEAC</p>
        </div>
        @can('manage-settings')
        <a href="{{ route('referentiels.thematiques.create') }}" class="btn-ceeac">
            <i class="bi bi-plus-lg me-1"></i>Nouveau domaine
        </a>
        @endcan
    </div>

    <div class="row g-3">
        @forelse($domains as $domain)
        <div class="col-md-6 col-xl-4">
            <div class="sig-card h-100">
                <div class="sig-card-body">
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:48px;height:48px;background:{{ $domain->color_hex ? $domain->color_hex . '22' : '#e8eef7' }};">
                            <i class="bi {{ $domain->icon ?? 'bi-tag' }} fs-4"
                               style="color:{{ $domain->color_hex ?? '#1A3A5C' }};"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-bold" style="color:var(--ceeac-blue-dark);font-size:14px;">
                                <a href="{{ route('referentiels.thematiques.show', $domain) }}"
                                   class="text-decoration-none" style="color:inherit;">
                                    {{ $domain->name }}
                                </a>
                            </div>
                            @if($domain->name_en)
                            <div class="text-muted" style="font-size:11px;font-style:italic;">{{ $domain->name_en }}</div>
                            @endif
                            <span class="badge bg-light text-dark border" style="font-size:10px;">{{ $domain->code }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-1">
                            @if(!$domain->is_active)
                            <span class="badge bg-secondary" style="font-size:9px;">Inactif</span>
                            @endif
                            @can('manage-settings')
                            <a href="{{ route('referentiels.thematiques.edit', $domain) }}"
                               class="btn btn-sm btn-outline-secondary" title="Modifier">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @endcan
                        </div>
                    </div>

                    @if($domain->description)
                    <p class="text-muted mb-3" style="font-size:12px;line-height:1.5;">
                        {{ Str::limit($domain->description, 120) }}
                    </p>
                    @endif

                    {{-- Sous-domaines --}}
                    @if($domain->children->isNotEmpty())
                    <div class="d-flex flex-wrap gap-1 mb-2">
                        @foreach($domain->children->take(6) as $child)
                        <a href="{{ route('referentiels.thematiques.show', $child) }}"
                           class="badge text-decoration-none"
                           style="font-size:10px;background:{{ $domain->color_hex ? $domain->color_hex . '18' : '#f0f4fa' }};color:{{ $domain->color_hex ?? '#1A3A5C' }};border:1px solid {{ $domain->color_hex ? $domain->color_hex . '44' : '#c8d8ec' }};">
                            {{ $child->name }}
                        </a>
                        @endforeach
                        @if($domain->children->count() > 6)
                        <span class="badge bg-light text-muted border" style="font-size:10px;">
                            +{{ $domain->children->count() - 6 }}
                        </span>
                        @endif
                    </div>
                    @endif

                    <div class="d-flex align-items-center justify-content-between mt-auto pt-2 border-top" style="font-size:11px;color:#6c757d;">
                        <span>{{ $domain->children->count() }} sous-domaine(s)</span>
                        <a href="{{ route('referentiels.thematiques.show', $domain) }}" style="font-size:11px;">
                            Voir le détail <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="sig-card text-center py-5">
                <i class="bi bi-tags fs-1 text-muted opacity-25 d-block mb-3"></i>
                <p class="text-muted mb-0">Aucun domaine thématique défini.</p>
                @can('manage-settings')
                <a href="{{ route('referentiels.thematiques.create') }}" class="btn-ceeac mt-3">
                    <i class="bi bi-plus-lg me-1"></i>Créer le premier domaine
                </a>
                @endcan
            </div>
        </div>
        @endforelse
    </div>
</x-app-layout>
