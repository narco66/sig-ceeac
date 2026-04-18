<x-app-layout>
    @php $title = $layer->name; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Couches SIG', 'url' => route('layers.index')],
        ['label' => $layer->name],
    ]; @endphp

    {{-- ── En-tête page ── --}}
    <div class="sig-page-header">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-{{ $layer->statusColor() }} fs-6">
                    <i class="bi {{ $layer->statusIcon() }} me-1"></i>{{ $layer->statusLabel() }}
                </span>
                @if($layer->is_public)
                <span class="badge bg-info"><i class="bi bi-globe me-1"></i>Public</span>
                @endif
                @if($layer->is_downloadable)
                <span class="badge bg-success"><i class="bi bi-download me-1"></i>Téléchargeable</span>
                @endif
            </div>
            <h1 class="sig-page-title">
                <i class="bi bi-layers-fill me-2 text-ceeac"></i>{{ $layer->name }}
            </h1>
            <p class="sig-page-subtitle" style="font-family:monospace;">{{ $layer->code }}</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            @if($layer->is_downloadable && $layer->hasFile())
            <a href="{{ route('layers.download', $layer) }}" class="btn btn-outline-success">
                <i class="bi bi-download"></i> Télécharger
                @if($layer->file_size_human)
                    <span class="badge bg-success ms-1">{{ $layer->file_size_human }}</span>
                @endif
            </a>
            @endif
            @can('update', $layer)
            <a href="{{ route('layers.edit', $layer) }}" class="btn-ceeac-outline">
                <i class="bi bi-pencil"></i> Modifier
            </a>
            @endcan
            @can('delete', $layer)
            <form method="POST" action="{{ route('layers.destroy', $layer) }}"
                  onsubmit="return confirm('Supprimer définitivement cette couche ?')">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger">
                    <i class="bi bi-trash"></i> Supprimer
                </button>
            </form>
            @endcan
        </div>
    </div>

    <div class="row g-4">

        {{-- ── Colonne principale ── --}}
        <div class="col-lg-8">

            {{-- Description --}}
            @if($layer->abstract)
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-file-text me-2 text-ceeac"></i>Description</h6>
                </div>
                <div class="sig-card-body">
                    <p class="mb-0" style="font-size:14px;line-height:1.7;">{{ $layer->abstract }}</p>
                </div>
            </div>
            @endif

            {{-- Métadonnées ── --}}
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-card-list me-2 text-ceeac"></i>Métadonnées</h6>
                </div>
                <div class="sig-card-body p-0">
                    <table class="table table-sm mb-0" style="font-size:13px;">
                        <tbody>
                        <tr>
                            <th class="ps-4 text-muted fw-normal" style="width:200px;">Catégorie</th>
                            <td>{{ $layer->category?->name ?? '—' }}</td>
                        </tr>
                        @if($layer->category?->domain)
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Domaine thématique</th>
                            <td>{{ $layer->category->domain->name }}</td>
                        </tr>
                        @endif
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Type de géométrie</th>
                            <td><code>{{ $layer->geometry_type }}</code></td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Type de source</th>
                            <td><code>{{ strtoupper($layer->source_type) }}</code></td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Système de référence</th>
                            <td>{{ $layer->crs?->name ?? '—' }}{{ $layer->crs ? ' (EPSG:'.$layer->crs->epsg_code.')' : '' }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Niveau de sensibilité</th>
                            <td>{{ $layer->sensitivityLevel?->name ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Organisation</th>
                            <td>{{ $layer->organisation?->name ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Propriétaire</th>
                            <td>{{ $layer->owner?->name ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Date des données</th>
                            <td>{{ $layer->data_date?->format('d/m/Y') ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Dernière mise à jour</th>
                            <td>{{ $layer->last_update_date?->format('d/m/Y') ?? '—' }}</td>
                        </tr>
                        @if($layer->feature_count)
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Nombre d'entités</th>
                            <td>{{ number_format($layer->feature_count, 0, ',', ' ') }}</td>
                        </tr>
                        @endif
                        @if($layer->source_url)
                        <tr>
                            <th class="ps-4 text-muted fw-normal">URL source</th>
                            <td><a href="{{ $layer->source_url }}" target="_blank" rel="noopener">{{ $layer->source_url }}</a></td>
                        </tr>
                        @endif
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- GeoServer ── --}}
            @if($layer->geoserver_layer)
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-cloud-fill me-2 text-ceeac"></i>Configuration GeoServer</h6>
                </div>
                <div class="sig-card-body p-0">
                    <table class="table table-sm mb-0" style="font-size:13px;">
                        <tbody>
                        <tr>
                            <th class="ps-4 text-muted fw-normal" style="width:200px;">Workspace</th>
                            <td><code>{{ $layer->geoserver_workspace ?? config('sig.geoserver.workspace') }}</code></td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Store</th>
                            <td><code>{{ $layer->geoserver_store ?? '—' }}</code></td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Couche</th>
                            <td><code>{{ $layer->full_layer_name }}</code></td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Style</th>
                            <td><code>{{ $layer->default_style ?? '—' }}</code></td>
                        </tr>
                        @if($layer->wms_url)
                        <tr>
                            <th class="ps-4 text-muted fw-normal">URL WMS</th>
                            <td><a href="{{ $layer->wms_url }}" target="_blank" rel="noopener" style="font-size:12px;font-family:monospace;">{{ $layer->wms_url }}</a></td>
                        </tr>
                        @endif
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            {{-- Aperçu cartographique WMS ── --}}
            @if($layer->on_geoserver && $layer->geoserver_layer && $layer->wms_url)
            <div class="sig-card mb-4">
                <div class="sig-card-header d-flex justify-content-between align-items-center">
                    <h6 class="sig-card-title"><i class="bi bi-map me-2 text-ceeac"></i>Aperçu cartographique</h6>
                    <a href="{{ route('cartes.show') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrows-fullscreen me-1"></i>Carte complète
                    </a>
                </div>
                <div class="sig-card-body p-0">
                    <div id="layer-preview-map" style="height:280px;width:100%;border-radius:0 0 8px 8px;"></div>
                </div>
            </div>
            @endif

            {{-- Fichier géospatial ── --}}
            @if($layer->file_path)
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-file-earmark-zip me-2 text-ceeac"></i>Fichier de données</h6>
                </div>
                <div class="sig-card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="fw-semibold" style="font-size:13px;">{{ $layer->file_original_name ?? basename($layer->file_path) }}</div>
                            <div class="text-muted" style="font-size:12px;">
                                {{ $layer->file_mime_type ?? '—' }}
                                @if($layer->file_size_human)
                                    · {{ $layer->file_size_human }}
                                @endif
                            </div>
                        </div>
                        @if($layer->is_downloadable && $layer->hasFile())
                        <a href="{{ route('layers.download', $layer) }}" class="btn btn-sm btn-outline-success">
                            <i class="bi bi-download me-1"></i>Télécharger
                        </a>
                        @else
                        <span class="badge bg-secondary">Non téléchargeable</span>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            {{-- Pays membres ── --}}
            @if($layer->countries->isNotEmpty())
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-flag me-2 text-ceeac"></i>Pays membres concernés</h6>
                </div>
                <div class="sig-card-body">
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($layer->countries as $country)
                        <span class="badge bg-light text-dark border fs-6">
                            {{ $country->name }}
                        </span>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            {{-- Historique workflow ── --}}
            @if($layer->workflowHistory->isNotEmpty())
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-clock-history me-2 text-ceeac"></i>Historique du workflow</h6>
                </div>
                <div class="sig-card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach($layer->workflowHistory as $history)
                        @php
                            $from = is_string($history->from_status) ? App\Enums\WorkflowStatus::tryFrom($history->from_status) : null;
                            $to   = is_string($history->to_status) ? App\Enums\WorkflowStatus::tryFrom($history->to_status) : null;
                        @endphp
                        <div class="list-group-item px-4 py-3">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                @if($from)
                                <span class="badge bg-{{ $from->color() }}">{{ $from->label() }}</span>
                                @else
                                <span class="badge bg-secondary">Initial</span>
                                @endif
                                <i class="bi bi-arrow-right text-muted"></i>
                                <span class="badge bg-{{ $to?->color() ?? 'secondary' }}">{{ $to?->label() ?? ($history->to_status ?: 'Inconnu') }}</span>
                                <span class="ms-auto text-muted" style="font-size:11px;">
                                    {{ $history->transitioned_at->format('d/m/Y H:i') }}
                                </span>
                            </div>
                            <div style="font-size:12px;color:#6b7280;">
                                Par <strong>{{ $history->user?->name ?? 'Système' }}</strong>
                                @if($history->comment)
                                — {{ $history->comment }}
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

        </div>

        {{-- ── Colonne latérale ── --}}
        <div class="col-lg-4">

            {{-- Workflow action ── --}}
            @can('transition', $layer)
            @php $transitions = $layer->allowedTransitions(); @endphp
            @if(count($transitions))
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-arrow-left-right me-2 text-ceeac"></i>Changer le statut</h6>
                </div>
                <div class="sig-card-body">
                    <form method="POST" action="{{ route('layers.transition', $layer) }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size:13px;">Nouveau statut</label>
                            <select name="transition" class="form-select">
                                @foreach($transitions as $st)
                                <option value="{{ $st->value }}">{{ $st->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size:13px;">Commentaire</label>
                            <textarea name="comment" class="form-control" rows="2"
                                      placeholder="Motif de la transition…" style="font-size:13px;"></textarea>
                        </div>
                        <button type="submit" class="btn-ceeac w-100">
                            <i class="bi bi-arrow-left-right"></i> Valider la transition
                        </button>
                    </form>
                </div>
            </div>
            @endif
            @endcan

            {{-- Infos rapides ── --}}
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-info-circle me-2 text-ceeac"></i>Infos rapides</h6>
                </div>
                <div class="sig-card-body">
                    <div class="d-flex flex-column gap-2" style="font-size:13px;">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Publique</span>
                            <span>
                                @if($layer->is_public)
                                    <i class="bi bi-check-circle-fill text-success"></i> Oui
                                @else
                                    <i class="bi bi-x-circle-fill text-danger"></i> Non
                                @endif
                            </span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Interrogeable</span>
                            <span>
                                @if($layer->is_queryable)
                                    <i class="bi bi-check-circle-fill text-success"></i> Oui
                                @else
                                    <i class="bi bi-x-circle-fill text-danger"></i> Non
                                @endif
                            </span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Téléchargeable</span>
                            <span>
                                @if($layer->is_downloadable)
                                    <i class="bi bi-check-circle-fill text-success"></i> Oui
                                @else
                                    <i class="bi bi-x-circle-fill text-danger"></i> Non
                                @endif
                            </span>
                        </div>
                        <hr class="my-1">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Créée le</span>
                            <span>{{ $layer->created_at->format('d/m/Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Modifiée</span>
                            <span>{{ $layer->updated_at->diffForHumans() }}</span>
                        </div>
                        @if($layer->validated_at)
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Validée le</span>
                            <span>{{ $layer->validated_at->format('d/m/Y') }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Liens utiles ── --}}
            <div class="sig-card">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-link-45deg me-2 text-ceeac"></i>Liens utiles</h6>
                </div>
                <div class="sig-card-body d-flex flex-column gap-2">
                    @if($layer->wms_url)
                    <a href="{{ $layer->wms_url }}?SERVICE=WMS&VERSION=1.1.1&REQUEST=GetCapabilities"
                       target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary w-100">
                        <i class="bi bi-cloud-arrow-down me-1"></i> Capabilities WMS
                    </a>
                    @endif
                    <a href="{{ route('layers.index') }}" class="btn btn-sm btn-outline-secondary w-100">
                        <i class="bi bi-arrow-left me-1"></i> Retour à la liste
                    </a>
                    @can('update', $layer)
                    <a href="{{ route('layers.edit', $layer) }}" class="btn-ceeac w-100 text-center" style="font-size:13px;">
                        <i class="bi bi-pencil me-1"></i> Modifier
                    </a>
                    @endcan
                </div>
            </div>

        </div>
    </div>

@if($layer->on_geoserver && $layer->geoserver_layer && $layer->wms_url)
@push('scripts')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ol@v9.2.4/ol.css">
<script src="https://cdn.jsdelivr.net/npm/ol@v9.2.4/dist/ol.js"></script>
<script>
(function() {
    const wmsUrl    = @json($layer->wms_url);
    const layerName = @json($layer->full_layer_name);
    const bbox = {
        minX: @json($layer->bbox_min_x ?? 8.0),
        minY: @json($layer->bbox_min_y ?? -12.0),
        maxX: @json($layer->bbox_max_x ?? 36.0),
        maxY: @json($layer->bbox_max_y ?? 12.0),
    };

    const map = new ol.Map({
        target: 'layer-preview-map',
        layers: [
            new ol.layer.Tile({
                source: new ol.source.OSM(),
                opacity: 0.7,
            }),
            new ol.layer.Tile({
                source: new ol.source.TileWMS({
                    url: wmsUrl,
                    params: { 'LAYERS': layerName, 'TILED': true, 'FORMAT': 'image/png', 'TRANSPARENT': true },
                    serverType: 'geoserver',
                }),
                opacity: 0.85,
            }),
        ],
        view: new ol.View({
            projection: 'EPSG:4326',
            center: [(bbox.minX + bbox.maxX) / 2, (bbox.minY + bbox.maxY) / 2],
            zoom: 4,
        }),
        controls: ol.control.defaults.defaults({ zoom: true, rotate: false, attribution: false }),
    });

    // Zoom sur l'étendue de la couche si bbox définie
    if (bbox.minX && bbox.maxX) {
        map.getView().fit([bbox.minX, bbox.minY, bbox.maxX, bbox.maxY], {
            padding: [20, 20, 20, 20],
            maxZoom: 10,
        });
    }
})();
</script>
@endpush
@endif

</x-app-layout>
