@php
    $title = 'GeoServer';
    $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Administration'],
        ['label' => 'GeoServer'],
    ];
@endphp

<x-app-layout>
    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-cloud-upload-fill me-2 text-ceeac"></i>Administration GeoServer
            </h1>
            <p class="sig-page-subtitle">Publication et synchronisation des couches cartographiques</p>
        </div>
        @if($available)
        <form method="POST" action="{{ route('admin.geoserver.publish-all') }}"
              onsubmit="return confirm('Publier toutes les couches sur GeoServer ?')">
            @csrf
            <button type="submit" class="btn-ceeac">
                <i class="bi bi-cloud-upload me-1"></i> Tout publier
            </button>
        </form>
        @endif
    </div>

    @if(session('geoserver_publish_failures'))
    <div class="sig-card mb-4 border-start border-danger border-4">
        <div class="sig-card-header">
            <h6 class="sig-card-title">
                <i class="bi bi-exclamation-triangle-fill me-2 text-danger"></i>Echecs de publication
            </h6>
        </div>
        <div class="sig-card-body">
            <ul class="mb-0 ps-3" style="font-size:13px;">
                @foreach(session('geoserver_publish_failures', []) as $failure)
                <li class="mb-2">
                    <strong>{{ $failure['layer'] ?? 'Couche inconnue' }}</strong>
                    <span class="text-muted">: {{ $failure['message'] ?? 'Echec inconnu.' }}</span>
                </li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    {{-- Statut GeoServer --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="sig-stat-card">
                <div class="sig-stat-icon {{ $available ? 'sig-stat-icon-green' : 'sig-stat-icon-red' }}">
                    <i class="bi bi-{{ $available ? 'check-circle-fill' : 'x-circle-fill' }}"></i>
                </div>
                <div class="sig-stat-info">
                    <div class="sig-stat-value" style="font-size:15px;">
                        {{ $available ? 'En ligne' : 'Hors ligne' }}
                    </div>
                    <div class="sig-stat-label">Statut GeoServer</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="sig-stat-card">
                <div class="sig-stat-icon sig-stat-icon-blue">
                    <i class="bi bi-layers-fill"></i>
                </div>
                <div class="sig-stat-info">
                    <div class="sig-stat-value">{{ $layers->count() }}</div>
                    <div class="sig-stat-label">Couches configurées</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="sig-stat-card">
                <div class="sig-stat-icon sig-stat-icon-green">
                    <i class="bi bi-broadcast"></i>
                </div>
                <div class="sig-stat-info">
                    <div class="sig-stat-value">{{ $layers->where('is_on_geoserver', true)->count() }}</div>
                    <div class="sig-stat-label">Publiées sur GeoServer</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Infos connexion --}}
    <div class="sig-card mb-4">
        <div class="sig-card-header">
            <h6 class="sig-card-title"><i class="bi bi-info-circle me-2 text-ceeac"></i>Connexion</h6>
        </div>
        <div class="sig-card-body">
            <div class="row g-3" style="font-size:13px;">
                <div class="col-md-4">
                    <div class="text-muted mb-1" style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;">URL GeoServer</div>
                    <code style="font-size:12px;">{{ config('sig.geoserver.url') }}</code>
                </div>
                <div class="col-md-3">
                    <div class="text-muted mb-1" style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;">Workspace</div>
                    <code style="font-size:12px;">{{ config('sig.geoserver.workspace') }}</code>
                </div>
                <div class="col-md-3">
                    <div class="text-muted mb-1" style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;">Version</div>
                    <span>{{ $version ?? '—' }}</span>
                </div>
                <div class="col-md-2">
                    <div class="text-muted mb-1" style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;">Statut</div>
                    <span class="badge {{ $available ? 'bg-success' : 'bg-danger' }}">
                        {{ $available ? 'Connecté' : 'Non joignable' }}
                    </span>
                </div>
            </div>

            @if($available)
            <div class="mt-3 pt-3 border-top d-flex gap-3 flex-wrap" style="font-size:12px;">
                <a href="{{ $wmsUrl }}" target="_blank" class="btn-ceeac-outline" style="font-size:12px;padding:5px 12px;">
                    <i class="bi bi-box-arrow-up-right me-1"></i> WMS Capabilities
                </a>
                <a href="{{ $wfsUrl }}" target="_blank" class="btn-ceeac-outline" style="font-size:12px;padding:5px 12px;">
                    <i class="bi bi-box-arrow-up-right me-1"></i> WFS Capabilities
                </a>
            </div>
            @endif
        </div>
    </div>

    {{-- Table des couches --}}
    <div class="sig-card">
        <div class="sig-card-header">
            <h6 class="sig-card-title">
                <i class="bi bi-list-ul me-2 text-ceeac"></i>
                Couches SIG
                <span class="ms-2 text-muted" style="font-size:11px;font-weight:400;">
                    (uniquement les couches avec un nom GeoServer configuré)
                </span>
            </h6>
        </div>

        @if($layers->isEmpty())
        <div class="sig-card-body text-center py-5 text-muted">
            <i class="bi bi-layers fs-1 d-block mb-3 opacity-25"></i>
            <p class="fw-semibold mb-1">Aucune couche avec un nom GeoServer configuré</p>
            <p style="font-size:13px;">Renseignez le champ <em>Nom couche GeoServer</em> lors de la création/édition d'une couche.</p>
            <a href="{{ route('layers.index') }}" class="btn-ceeac mt-2">
                <i class="bi bi-layers me-1"></i> Gérer les couches
            </a>
        </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size:13px;">
                <thead style="background:#f8fafc;font-size:11px;text-transform:uppercase;letter-spacing:.5px;color:#6b7280;">
                    <tr>
                        <th class="ps-4">Couche</th>
                        <th>Catégorie</th>
                        <th>Statut SIG</th>
                        <th>GeoServer</th>
                        <th>Nom GS</th>
                        <th>Dernière synchro</th>
                        <th class="pe-4 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($layers as $layer)
                    @php
                        $wmsService  = $layer->ogcServices->first();
                        $lastSync    = $wmsService?->last_sync_at;
                        $publishedAt = $wmsService?->published_at;
                    @endphp
                    <tr>
                        <td class="ps-4">
                            <a href="{{ route('layers.show', $layer) }}"
                               class="fw-semibold text-decoration-none"
                               style="color:var(--ceeac-blue-dark);">
                                {{ $layer->name }}
                            </a>
                            @if($layer->code)
                            <div class="text-muted" style="font-size:10.5px;"><code>{{ $layer->code }}</code></div>
                            @endif
                        </td>
                        <td class="text-muted">{{ $layer->category?->name ?? '—' }}</td>
                        <td>
                            @php
                                $sc = match($layer->status) {
                                    'published' => 'success', 'validated' => 'primary',
                                    'under_review' => 'warning', 'rejected' => 'danger',
                                    default => 'secondary',
                                };
                            @endphp
                            <span class="badge bg-{{ $sc }}" style="font-size:10.5px;">{{ $layer->status }}</span>
                        </td>
                        <td>
                            @if($layer->is_on_geoserver)
                            <span class="badge bg-success" style="font-size:10.5px;">
                                <i class="bi bi-broadcast me-1"></i>Publié
                            </span>
                            @else
                            <span class="badge bg-light text-muted border" style="font-size:10.5px;">
                                <i class="bi bi-x-circle me-1"></i>Non publié
                            </span>
                            @endif
                        </td>
                        <td>
                            <code style="font-size:11px;">
                                {{ $layer->geoserver_workspace ?? config('sig.geoserver.workspace') }}:{{ $layer->geoserver_layer }}
                            </code>
                        </td>
                        <td class="text-muted" style="font-size:11.5px;">
                            @if($lastSync)
                            {{ $lastSync->diffForHumans() }}
                            @else
                            <span>—</span>
                            @endif
                        </td>
                        <td class="pe-4 text-end">
                            <div class="d-flex gap-1 justify-content-end">
                                {{-- Publier --}}
                                @if($available)
                                <form method="POST" action="{{ route('admin.geoserver.publish', $layer) }}"
                                      onsubmit="return confirm('Publier « {{ addslashes($layer->name) }} » sur GeoServer ?')">
                                    @csrf
                                    <button type="submit"
                                            class="btn btn-sm {{ $layer->is_on_geoserver ? 'btn-outline-primary' : 'btn-outline-success' }}"
                                            style="font-size:11px;"
                                            title="{{ $layer->is_on_geoserver ? 'Mettre à jour' : 'Publier' }}">
                                        <i class="bi bi-cloud-upload"></i>
                                        {{ $layer->is_on_geoserver ? 'Màj' : 'Publier' }}
                                    </button>
                                </form>

                                {{-- Synchroniser (metadata) --}}
                                @if($layer->is_on_geoserver)
                                <form method="POST" action="{{ route('admin.geoserver.sync', $layer) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-secondary"
                                            style="font-size:11px;" title="Synchroniser les métadonnées">
                                        <i class="bi bi-arrow-clockwise"></i>
                                    </button>
                                </form>

                                {{-- Dépublier --}}
                                <form method="POST" action="{{ route('admin.geoserver.unpublish', $layer) }}"
                                      onsubmit="return confirm('Retirer « {{ addslashes($layer->name) }} » de GeoServer ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                            style="font-size:11px;" title="Dépublier">
                                        <i class="bi bi-cloud-slash"></i>
                                    </button>
                                </form>
                                @endif

                                @else
                                <span class="text-muted" style="font-size:11px;">GeoServer hors ligne</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</x-app-layout>
