<x-app-layout>
    @php $title = 'Modifier : ' . $layer->name; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Couches SIG', 'url' => route('layers.index')],
        ['label' => $layer->name, 'url' => route('layers.show', $layer)],
        ['label' => 'Modifier'],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-pencil-fill me-2 text-ceeac"></i>Modifier la couche
            </h1>
            <p class="sig-page-subtitle" style="font-family:monospace;">{{ $layer->code }}</p>
        </div>
        <a href="{{ route('layers.show', $layer) }}" class="btn-ceeac-outline">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    <form method="POST" action="{{ route('layers.update', $layer) }}"
          enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="row g-4">

            {{-- ── Colonne principale ── --}}
            <div class="col-lg-8">

                {{-- Identification --}}
                <div class="sig-card mb-4">
                    <div class="sig-card-header">
                        <h6 class="sig-card-title"><i class="bi bi-info-circle me-2 text-ceeac"></i>Identification</h6>
                    </div>
                    <div class="sig-card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Code <span class="text-danger">*</span></label>
                                <input type="text" name="code"
                                       class="form-control @error('code') is-invalid @enderror"
                                       value="{{ old('code', $layer->code) }}"
                                       style="font-family:monospace;" maxlength="50">
                                @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">Nom (FR) <span class="text-danger">*</span></label>
                                <input type="text" name="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $layer->name) }}">
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Nom (EN)</label>
                                <input type="text" name="name_en" class="form-control"
                                       value="{{ old('name_en', $layer->name_en) }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Résumé / Description</label>
                                <textarea name="abstract" class="form-control" rows="3">{{ old('abstract', $layer->abstract) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Classification --}}
                <div class="sig-card mb-4">
                    <div class="sig-card-header">
                        <h6 class="sig-card-title"><i class="bi bi-tags me-2 text-ceeac"></i>Classification</h6>
                    </div>
                    <div class="sig-card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Catégorie</label>
                                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                                    <option value="">— Sélectionner —</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}"
                                            @selected(old('category_id', $layer->category_id) == $cat->id)>
                                            {{ $cat->name }}{{ $cat->domain ? ' ('.$cat->domain->name.')' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Niveau de sensibilité</label>
                                <select name="sensitivity_level_id" class="form-select @error('sensitivity_level_id') is-invalid @enderror">
                                    <option value="">— Sélectionner —</option>
                                    @foreach($sensitivityLevels as $lvl)
                                        <option value="{{ $lvl->id }}"
                                            @selected(old('sensitivity_level_id', $layer->sensitivity_level_id) == $lvl->id)>
                                            {{ $lvl->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('sensitivity_level_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Type de géométrie <span class="text-danger">*</span></label>
                                <select name="geometry_type" class="form-select @error('geometry_type') is-invalid @enderror">
                                    <option value="">— Sélectionner —</option>
                                    @foreach($geometryTypes as $gt)
                                        <option value="{{ $gt }}"
                                            @selected(old('geometry_type', $layer->geometry_type) === $gt)>{{ $gt }}</option>
                                    @endforeach
                                </select>
                                @error('geometry_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Type de source <span class="text-danger">*</span></label>
                                <select name="source_type" class="form-select @error('source_type') is-invalid @enderror">
                                    <option value="">— Sélectionner —</option>
                                    @foreach($sourceTypes as $st)
                                        <option value="{{ $st }}"
                                            @selected(old('source_type', $layer->source_type) === $st)>{{ strtoupper($st) }}</option>
                                    @endforeach
                                </select>
                                @error('source_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Système de référence</label>
                                <select name="crs_id" class="form-select @error('crs_id') is-invalid @enderror">
                                    <option value="">— Sélectionner —</option>
                                    @foreach($crsList as $crs)
                                        <option value="{{ $crs->id }}"
                                            @selected(old('crs_id', $layer->crs_id) == $crs->id)>
                                            {{ $crs->name }} (EPSG:{{ $crs->epsg_code }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('crs_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Organisation</label>
                                <select name="organisation_id" class="form-select">
                                    <option value="">— Aucune —</option>
                                    @foreach($organisations as $org)
                                        <option value="{{ $org->id }}"
                                            @selected(old('organisation_id', $layer->organisation_id) == $org->id)>
                                            {{ $org->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Pays membres --}}
                <div class="sig-card mb-4">
                    <div class="sig-card-header">
                        <h6 class="sig-card-title"><i class="bi bi-flag me-2 text-ceeac"></i>Pays membres concernés</h6>
                    </div>
                    <div class="sig-card-body">
                        @php $layerCountries = old('countries', $layer->countries->pluck('id')->toArray()); @endphp
                        <div class="row g-2">
                            @foreach($countries as $country)
                            <div class="col-6 col-md-4 col-lg-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                           name="countries[]" value="{{ $country->id }}"
                                           id="country-{{ $country->id }}"
                                           @checked(in_array($country->id, $layerCountries))>
                                    <label class="form-check-label" for="country-{{ $country->id }}" style="font-size:13px;">
                                        {{ $country->name }}
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- GeoServer --}}
                <div class="sig-card mb-4">
                    <div class="sig-card-header">
                        <h6 class="sig-card-title"><i class="bi bi-cloud-fill me-2 text-ceeac"></i>Configuration GeoServer</h6>
                    </div>
                    <div class="sig-card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Workspace</label>
                                <input type="text" name="geoserver_workspace" class="form-control"
                                       value="{{ old('geoserver_workspace', $layer->geoserver_workspace) }}"
                                       style="font-family:monospace;">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Store</label>
                                <input type="text" name="geoserver_store" class="form-control"
                                       value="{{ old('geoserver_store', $layer->geoserver_store) }}"
                                       style="font-family:monospace;">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Nom de la couche</label>
                                <input type="text" name="geoserver_layer" class="form-control"
                                       value="{{ old('geoserver_layer', $layer->geoserver_layer) }}"
                                       style="font-family:monospace;">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Style par défaut</label>
                                <input type="text" name="default_style" class="form-control"
                                       value="{{ old('default_style', $layer->default_style) }}"
                                       style="font-family:monospace;">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Échelle min.</label>
                                <input type="number" name="min_scale" class="form-control"
                                       value="{{ old('min_scale', $layer->min_scale) }}" min="0">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Échelle max.</label>
                                <input type="number" name="max_scale" class="form-control"
                                       value="{{ old('max_scale', $layer->max_scale) }}" min="0">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Source & dates --}}
                <div class="sig-card mb-4">
                    <div class="sig-card-header">
                        <h6 class="sig-card-title"><i class="bi bi-calendar-date me-2 text-ceeac"></i>Source & Dates</h6>
                    </div>
                    <div class="sig-card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Date des données</label>
                                <input type="date" name="data_date" class="form-control"
                                       value="{{ old('data_date', $layer->data_date?->format('Y-m-d')) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Dernière mise à jour</label>
                                <input type="date" name="last_update_date" class="form-control"
                                       value="{{ old('last_update_date', $layer->last_update_date?->format('Y-m-d')) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nombre d'entités</label>
                                <input type="number" name="feature_count" class="form-control"
                                       value="{{ old('feature_count', $layer->feature_count) }}" min="0">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">URL source</label>
                                <input type="url" name="source_url" class="form-control"
                                       value="{{ old('source_url', $layer->source_url) }}">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Emprise géographique (BBox) --}}
                <div class="sig-card mb-4">
                    <div class="sig-card-header">
                        <h6 class="sig-card-title"><i class="bi bi-bounding-box me-2 text-ceeac"></i>Emprise géographique (BBox)</h6>
                    </div>
                    <div class="sig-card-body">
                        <div class="row g-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold" style="font-size:12px;">Longitude min. (Ouest)</label>
                                <input type="number" name="bbox_min_x" class="form-control @error('bbox_min_x') is-invalid @enderror"
                                       step="0.0000001" min="-180" max="180"
                                       value="{{ old('bbox_min_x', $layer->bbox_min_x) }}">
                                @error('bbox_min_x')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold" style="font-size:12px;">Latitude min. (Sud)</label>
                                <input type="number" name="bbox_min_y" class="form-control @error('bbox_min_y') is-invalid @enderror"
                                       step="0.0000001" min="-90" max="90"
                                       value="{{ old('bbox_min_y', $layer->bbox_min_y) }}">
                                @error('bbox_min_y')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold" style="font-size:12px;">Longitude max. (Est)</label>
                                <input type="number" name="bbox_max_x" class="form-control @error('bbox_max_x') is-invalid @enderror"
                                       step="0.0000001" min="-180" max="180"
                                       value="{{ old('bbox_max_x', $layer->bbox_max_x) }}">
                                @error('bbox_max_x')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold" style="font-size:12px;">Latitude max. (Nord)</label>
                                <input type="number" name="bbox_max_y" class="form-control @error('bbox_max_y') is-invalid @enderror"
                                       step="0.0000001" min="-90" max="90"
                                       value="{{ old('bbox_max_y', $layer->bbox_max_y) }}">
                                @error('bbox_max_y')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Fichier géospatial --}}
                <div class="sig-card mb-4">
                    <div class="sig-card-header">
                        <h6 class="sig-card-title"><i class="bi bi-file-earmark-zip me-2 text-ceeac"></i>Fichier de données</h6>
                    </div>
                    <div class="sig-card-body">
                        @if($layer->file_path)
                        <div class="alert alert-light border d-flex align-items-center gap-3 mb-3 py-2">
                            <i class="bi bi-file-earmark-check text-success fs-4"></i>
                            <div>
                                <div class="fw-semibold" style="font-size:13px;">{{ $layer->file_original_name ?? basename($layer->file_path) }}</div>
                                <div class="text-muted" style="font-size:11px;">
                                    Taille actuelle : {{ $layer->file_size_human ?? '—' }}
                                    · Remplacez le fichier ci-dessous pour le mettre à jour
                                </div>
                            </div>
                        </div>
                        @endif
                        <div>
                            <label class="form-label fw-semibold">{{ $layer->file_path ? 'Remplacer le fichier' : 'Fichier géospatial' }}</label>
                            <input type="file" name="layer_file"
                                   class="form-control @error('layer_file') is-invalid @enderror"
                                   accept=".zip,.geojson,.json,.gpkg,.kml,.kmz,.gml,.csv,.tif,.tiff">
                            @error('layer_file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="text-muted mt-1" style="font-size:11px;">
                                Formats acceptés : ZIP (Shapefile), GeoJSON, GeoPackage (.gpkg), KML, GML, CSV, GeoTIFF — max. 100 Mo
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ── Colonne latérale ── --}}
            <div class="col-lg-4">

                {{-- Statut actuel --}}
                <div class="sig-card mb-4" style="border-left:4px solid var(--ceeac-blue);">
                    <div class="sig-card-body">
                        <div class="fw-semibold mb-1" style="font-size:13px;">Statut actuel</div>
                        <span class="badge bg-{{ $layer->statusColor() }} fs-6">
                            <i class="bi {{ $layer->statusIcon() }} me-1"></i>{{ $layer->statusLabel() }}
                        </span>
                        <div class="mt-2 text-muted" style="font-size:11px;">
                            La modification n'affecte pas le statut du workflow.
                        </div>
                    </div>
                </div>

                {{-- Options --}}
                <div class="sig-card mb-4">
                    <div class="sig-card-header">
                        <h6 class="sig-card-title"><i class="bi bi-toggles me-2 text-ceeac"></i>Options</h6>
                    </div>
                    <div class="sig-card-body">
                        <div class="d-flex flex-column gap-3">

                            <div class="d-flex justify-content-between align-items-center p-3 rounded border bg-light">
                                <div>
                                    <div class="fw-semibold" style="font-size:13px;">Couche publique</div>
                                    <div class="text-muted" style="font-size:11px;">Accessible sans authentification</div>
                                </div>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" name="is_public"
                                           value="1" @checked(old('is_public', $layer->is_public))>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center p-3 rounded border bg-light">
                                <div>
                                    <div class="fw-semibold" style="font-size:13px;">Interrogeable</div>
                                    <div class="text-muted" style="font-size:11px;">GetFeatureInfo activé</div>
                                </div>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" name="is_queryable"
                                           value="1" @checked(old('is_queryable', $layer->is_queryable))>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center p-3 rounded border bg-light">
                                <div>
                                    <div class="fw-semibold" style="font-size:13px;">Téléchargeable</div>
                                    <div class="text-muted" style="font-size:11px;">Fichier disponible au téléchargement</div>
                                </div>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" name="is_downloadable"
                                           value="1" @checked(old('is_downloadable', $layer->is_downloadable))>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="sig-card">
                    <div class="sig-card-body d-flex flex-column gap-2">
                        <button type="submit" class="btn-ceeac w-100">
                            <i class="bi bi-save"></i> Enregistrer les modifications
                        </button>
                        <a href="{{ route('layers.show', $layer) }}" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-x"></i> Annuler
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </form>

</x-app-layout>
