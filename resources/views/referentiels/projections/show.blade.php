@php
    $title = $projection->name;
    $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'SRC', 'url' => route('referentiels.projections.index')],
        ['label' => $projection->name],
    ];
@endphp

<x-app-layout>
    <div class="sig-page-header d-flex align-items-start justify-content-between flex-wrap gap-3">
        <div>
            <h1 class="sig-page-title"><i class="bi bi-crosshair me-2 text-ceeac"></i>{{ $projection->name }}</h1>
            <div class="d-flex align-items-center gap-2 mt-1">
                <code class="bg-light border rounded px-2 py-1" style="font-size:13px;color:#1A3A5C;">{{ $projection->code }}</code>
                @if($projection->is_default)
                <span class="badge bg-warning text-dark" style="font-size:10px;"><i class="bi bi-star-fill me-1"></i>SRC par défaut</span>
                @endif
            </div>
        </div>
        @can('manage-settings')
        <div class="d-flex gap-2">
            <a href="{{ route('referentiels.projections.edit', $projection) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-pencil me-1"></i>Modifier
            </a>
            <form method="POST" action="{{ route('referentiels.projections.destroy', $projection) }}"
                  onsubmit="return confirm('Supprimer ce SRC ?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
            </form>
        </div>
        @endcan
    </div>

    <div class="row g-4">
        <div class="col-md-5">
            <div class="sig-card">
                <div class="sig-card-header"><h6 class="sig-card-title"><i class="bi bi-info-circle me-2 text-ceeac"></i>Paramètres techniques</h6></div>
                <div class="sig-card-body p-0">
                    @foreach([
                        ['SRID (EPSG)', $projection->srid],
                        ['Code', $projection->code],
                        ['Type', $projection->type ?? '—'],
                        ['Datum', $projection->datum ?? '—'],
                        ['Unité', $projection->unit ?? '—'],
                        ['Zone d\'utilisation', $projection->area_of_use ?? '—'],
                        ['SRC par défaut', $projection->is_default ? 'Oui' : 'Non'],
                        ['Statut', $projection->is_active ? 'Actif' : 'Inactif'],
                        ['Nb couches utilisant ce SRC', $layerCount],
                    ] as [$label, $value])
                    <div class="d-flex justify-content-between px-4 py-2 border-bottom gap-3" style="font-size:13px;">
                        <span class="text-muted flex-shrink-0">{{ $label }}</span>
                        <span class="fw-semibold text-end">{{ $value }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            @if($projection->description)
            <div class="sig-card mt-4">
                <div class="sig-card-header"><h6 class="sig-card-title"><i class="bi bi-text-paragraph me-2 text-ceeac"></i>Description</h6></div>
                <div class="sig-card-body" style="font-size:13px;line-height:1.7;">{{ $projection->description }}</div>
            </div>
            @endif
        </div>

        <div class="col-md-7">
            <div class="sig-card">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-layers me-2 text-ceeac"></i>Couches SIG utilisant ce SRC ({{ $layerCount }})</h6>
                </div>
                <div class="sig-card-body p-0">
                    @forelse($layers as $layer)
                    <div class="d-flex align-items-center px-4 py-2 border-bottom gap-3" style="font-size:13px;">
                        <i class="bi bi-layers text-ceeac"></i>
                        <div class="flex-grow-1">
                            <a href="{{ route('layers.show', $layer) }}" class="fw-medium text-decoration-none">{{ $layer->name }}</a>
                            <div class="text-muted" style="font-size:11px;">{{ $layer->category?->name ?? '—' }}</div>
                        </div>
                        <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:10px;">Publié</span>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted" style="font-size:13px;">
                        <i class="bi bi-layers fs-2 d-block mb-2 opacity-25"></i>
                        Aucune couche publiée avec ce SRC.
                    </div>
                    @endforelse
                    @if($layerCount > 20)
                    <div class="px-4 py-2 text-muted text-center" style="font-size:12px;">
                        Et {{ $layerCount - 20 }} autre(s) couche(s)…
                        <a href="{{ route('layers.index') }}" class="ms-1">Voir toutes</a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
