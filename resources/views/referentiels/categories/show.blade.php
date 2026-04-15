@php
    $title = $category->name;
    $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Catégories', 'url' => route('referentiels.categories.index')],
        ['label' => $category->name],
    ];
@endphp

<x-app-layout>
    <div class="sig-page-header d-flex align-items-start justify-content-between flex-wrap gap-3">
        <div class="d-flex gap-3 align-items-center">
            <i class="bi {{ $category->icon ?? 'bi-folder' }} fs-1 text-ceeac"></i>
            <div>
                <h1 class="sig-page-title mb-0">{{ $category->name }}</h1>
                @if($category->name_en)<p class="text-muted mb-1" style="font-style:italic;font-size:13px;">{{ $category->name_en }}</p>@endif
                <span class="badge bg-light text-dark border" style="font-size:11px;">{{ $category->code }}</span>
            </div>
        </div>
        @can('manage-settings')
        <div class="d-flex gap-2">
            <a href="{{ route('referentiels.categories.edit', $category) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-pencil me-1"></i>Modifier
            </a>
            <form method="POST" action="{{ route('referentiels.categories.destroy', $category) }}"
                  onsubmit="return confirm('Supprimer cette catégorie ?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
            </form>
        </div>
        @endcan
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="sig-card mb-4">
                <div class="sig-card-header"><h6 class="sig-card-title"><i class="bi bi-info-circle me-2 text-ceeac"></i>Informations</h6></div>
                <div class="sig-card-body p-0">
                    @foreach([
                        ['Code', $category->code],
                        ['Domaine', $category->domain?->name ?? '—'],
                        ['Parent', $category->parent?->name ?? '—'],
                        ['Couches publiées', $layers->count()],
                        ['Total couches', $category->layers_count],
                        ['Sous-catégories', $category->children->count()],
                        ['Statut', $category->is_active ? 'Actif' : 'Inactif'],
                    ] as [$label, $value])
                    <div class="d-flex justify-content-between px-4 py-2 border-bottom" style="font-size:13px;">
                        <span class="text-muted">{{ $label }}</span>
                        <span class="fw-semibold">{{ $value }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            @if($category->children->isNotEmpty())
            <div class="sig-card">
                <div class="sig-card-header"><h6 class="sig-card-title"><i class="bi bi-diagram-3 me-2 text-ceeac"></i>Sous-catégories</h6></div>
                <div class="sig-card-body p-0">
                    @foreach($category->children as $child)
                    <div class="d-flex align-items-center px-4 py-2 border-bottom gap-2" style="font-size:13px;">
                        <i class="bi {{ $child->icon ?? 'bi-folder' }} text-ceeac"></i>
                        <a href="{{ route('referentiels.categories.show', $child) }}" class="text-decoration-none flex-grow-1">
                            {{ $child->name }}
                        </a>
                        <span class="text-muted" style="font-size:11px;">{{ $child->layers->count() }} couche(s)</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <div class="col-md-8">
            @if($category->description)
            <div class="sig-card mb-4">
                <div class="sig-card-header"><h6 class="sig-card-title"><i class="bi bi-text-paragraph me-2 text-ceeac"></i>Description</h6></div>
                <div class="sig-card-body" style="font-size:13px;line-height:1.7;">{{ $category->description }}</div>
            </div>
            @endif

            <div class="sig-card">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-layers me-2 text-ceeac"></i>Couches SIG publiées ({{ $layers->count() }})</h6>
                    <a href="{{ route('layers.index', ['category_id' => $category->id]) }}" style="font-size:12px;">Voir toutes</a>
                </div>
                <div class="sig-card-body p-0">
                    @forelse($layers as $layer)
                    <div class="d-flex align-items-center px-4 py-2 border-bottom gap-3" style="font-size:13px;">
                        <i class="bi bi-layers text-ceeac"></i>
                        <div class="flex-grow-1">
                            <a href="{{ route('layers.show', $layer) }}" class="fw-medium text-decoration-none">{{ $layer->name }}</a>
                            <div class="text-muted" style="font-size:11px;">{{ $layer->organisation?->name ?? '—' }} · {{ $layer->geometry_type ?? '—' }}</div>
                        </div>
                        <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:10px;">Publié</span>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted" style="font-size:13px;">
                        <i class="bi bi-layers fs-2 d-block mb-2 opacity-25"></i>
                        Aucune couche publiée dans cette catégorie.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
