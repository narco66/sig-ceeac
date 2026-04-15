@php
    $title = $thematique->name;
    $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Domaines thématiques', 'url' => route('referentiels.thematiques.index')],
        ['label' => $thematique->name],
    ];
@endphp

<x-app-layout>
    <div class="sig-page-header d-flex align-items-start justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-3 d-flex align-items-center justify-content-center"
                 style="width:56px;height:56px;background:{{ $thematique->color_hex ? $thematique->color_hex . '22' : '#e8eef7' }};">
                <i class="bi {{ $thematique->icon ?? 'bi-tag' }} fs-2"
                   style="color:{{ $thematique->color_hex ?? '#1A3A5C' }};"></i>
            </div>
            <div>
                <h1 class="sig-page-title mb-0">{{ $thematique->name }}</h1>
                @if($thematique->name_en)
                <p class="text-muted mb-0" style="font-size:13px;font-style:italic;">{{ $thematique->name_en }}</p>
                @endif
                <span class="badge bg-light text-dark border mt-1" style="font-size:11px;">{{ $thematique->code }}</span>
            </div>
        </div>
        @can('manage-settings')
        <div class="d-flex gap-2">
            <a href="{{ route('referentiels.thematiques.edit', $thematique) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-pencil me-1"></i>Modifier
            </a>
            <form method="POST" action="{{ route('referentiels.thematiques.destroy', $thematique) }}"
                  onsubmit="return confirm('Supprimer ce domaine ?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
        </div>
        @endcan
    </div>

    {{-- Parent --}}
    @if($thematique->parent)
    <div class="alert alert-light border mb-4" style="font-size:13px;">
        <i class="bi bi-diagram-3 me-2 text-ceeac"></i>
        Sous-domaine de
        <a href="{{ route('referentiels.thematiques.show', $thematique->parent) }}" class="fw-semibold">
            {{ $thematique->parent->name }}
        </a>
    </div>
    @endif

    <div class="row g-4">
        {{-- Infos --}}
        <div class="col-md-4">
            <div class="sig-card mb-4">
                <div class="sig-card-header"><h6 class="sig-card-title"><i class="bi bi-info-circle me-2 text-ceeac"></i>Informations</h6></div>
                <div class="sig-card-body p-0">
                    @foreach([
                        ['Code', $thematique->code],
                        ['Ordre d\'affichage', $thematique->sort_order ?? '—'],
                        ['Statut', $thematique->is_active ? 'Actif' : 'Inactif'],
                        ['Nb couches', $layerCount],
                        ['Nb catégories', $categories->count()],
                    ] as [$label, $value])
                    <div class="d-flex justify-content-between px-4 py-2 border-bottom" style="font-size:13px;">
                        <span class="text-muted">{{ $label }}</span>
                        <span class="fw-semibold">{{ $value }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            @if($thematique->description)
            <div class="sig-card">
                <div class="sig-card-header"><h6 class="sig-card-title"><i class="bi bi-text-paragraph me-2 text-ceeac"></i>Description</h6></div>
                <div class="sig-card-body" style="font-size:13px;line-height:1.7;">{{ $thematique->description }}</div>
            </div>
            @endif
        </div>

        {{-- Catégories & sous-domaines --}}
        <div class="col-md-8">
            {{-- Sous-domaines --}}
            @if($thematique->children->isNotEmpty())
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-diagram-3 me-2 text-ceeac"></i>Sous-domaines ({{ $thematique->children->count() }})</h6>
                </div>
                <div class="sig-card-body p-0">
                    @foreach($thematique->children as $child)
                    <div class="d-flex align-items-center px-4 py-3 border-bottom gap-3" style="font-size:13px;">
                        <i class="bi {{ $child->icon ?? 'bi-tag' }} text-ceeac"></i>
                        <div class="flex-grow-1">
                            <a href="{{ route('referentiels.thematiques.show', $child) }}" class="fw-semibold text-decoration-none">
                                {{ $child->name }}
                            </a>
                            @if($child->children->isNotEmpty())
                            <div class="text-muted" style="font-size:11px;">{{ $child->children->count() }} sous-domaine(s)</div>
                            @endif
                        </div>
                        <span class="badge bg-light text-dark border" style="font-size:10px;">{{ $child->code }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Catégories --}}
            @if($categories->isNotEmpty())
            <div class="sig-card">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-folder me-2 text-ceeac"></i>Catégories de couches ({{ $categories->count() }})</h6>
                    <a href="{{ route('referentiels.categories.index', ['domain_id' => $thematique->id]) }}" style="font-size:12px;">Voir tout</a>
                </div>
                <div class="sig-card-body p-0">
                    @foreach($categories as $cat)
                    <div class="d-flex align-items-center px-4 py-2 border-bottom gap-3" style="font-size:13px;">
                        <i class="bi {{ $cat->icon ?? 'bi-folder' }} text-ceeac"></i>
                        <div class="flex-grow-1">
                            <a href="{{ route('referentiels.categories.show', $cat) }}" class="text-decoration-none fw-medium">
                                {{ $cat->name }}
                            </a>
                            @if($cat->children->count())
                            <span class="text-muted ms-1" style="font-size:11px;">· {{ $cat->children->count() }} sous-catégorie(s)</span>
                            @endif
                        </div>
                        <span class="badge bg-light text-dark border" style="font-size:10px;">{{ $cat->code }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
