<x-app-layout>
    @php $title = 'Nouvelle couche SIG'; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Couches SIG', 'url' => route('layers.index')],
        ['label' => 'Nouvelle couche'],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-plus-circle-fill me-2 text-ceeac"></i>Nouvelle couche SIG
            </h1>
            <p class="sig-page-subtitle">Remplissez les métadonnées de la nouvelle couche cartographique</p>
        </div>
        <a href="{{ route('layers.index') }}" class="btn-ceeac-outline">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    <form method="POST" action="{{ route('layers.store') }}" enctype="multipart/form-data" x-data="layerForm()">
        @csrf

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
                                <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                                       value="{{ old('code') }}" placeholder="ex: CEEAC-HYD-001"
                                       style="font-family:monospace;" maxlength="50">
                                @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">Nom (FR) <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name') }}" placeholder="Nom complet de la couche">
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Nom (EN)</label>
                                <input type="text" name="name_en" class="form-control"
                                       value="{{ old('name_en') }}" placeholder="Layer name in English">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Résumé / Description</label>
                                <textarea name="abstract" class="form-control" rows="3"
                                          placeholder="Description de la couche, son contenu et sa couverture géographique…">{{ old('abstract') }}</textarea>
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
                                <label class="form-label fw-semibold">Catégorie <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                                    <option value="">— Sélectionner —</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>
                                            {{ $cat->name }}{{ $cat->domain ? ' ('.$cat->domain->name.')' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Niveau de sensibilité <span class="text-danger">*</span></label>
                                <select name="sensitivity_level_id" class="form-select @error('sensitivity_level_id') is-invalid @enderror">
                                    <option value="">— Sélectionner —</option>
                                    @foreach($sensitivityLevels as $lvl)
                                        <option value="{{ $lvl->id }}" @selected(old('sensitivity_level_id') == $lvl->id)>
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
                                        <option value="{{ $gt }}" @selected(old('geometry_type') === $gt)>{{ $gt }}</option>
                                    @endforeach
                                </select>
                                @error('geometry_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Type de source <span class="text-danger">*</span></label>
                                <select name="source_type" class="form-select @error('source_type') is-invalid @enderror">
                                    <option value="">— Sélectionner —</option>
                                    @foreach($sourceTypes as $st)
                                        <option value="{{ $st }}" @selected(old('source_type') === $st)>{{ strtoupper($st) }}</option>
                                    @endforeach
                                </select>
                                @error('source_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Système de référence <span class="text-danger">*</span></label>
                                <select name="crs_id" class="form-select @error('crs_id') is-invalid @enderror">
                                    <option value="">— Sélectionner —</option>
                                    @foreach($crsList as $crs)
                                        <option value="{{ $crs->id }}" @selected(old('crs_id') == $crs->id)>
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
                                        <option value="{{ $org->id }}" @selected(old('organisation_id') == $org->id)>
                                            {{ $org->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Pays membres concernés --}}
                <div class="sig-card mb-4">
                    <div class="sig-card-header">
                        <h6 class="sig-card-title"><i class="bi bi-flag me-2 text-ceeac"></i>Pays membres concernés</h6>
                    </div>
                    <div class="sig-card-body">
                        <div class="row g-2">
                            @foreach($countries as $country)
                            <div class="col-6 col-md-4 col-lg-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                           name="countries[]" value="{{ $country->id }}"
                                           id="country-{{ $country->id }}"
                                           @checked(in_array($country->id, old('countries', [])))>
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
                                       value="{{ old('geoserver_workspace') }}"
                                       placeholder="ceeac" style="font-family:monospace;">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Store</label>
                                <input type="text" name="geoserver_store" class="form-control"
                                       value="{{ old('geoserver_store') }}"
                                       placeholder="sig_data" style="font-family:monospace;">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Nom de la couche</label>
                                <input type="text" name="geoserver_layer" class="form-control"
                                       value="{{ old('geoserver_layer') }}"
                                       placeholder="nom_couche" style="font-family:monospace;">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Style par défaut</label>
                                <input type="text" name="default_style" class="form-control"
                                       value="{{ old('default_style') }}"
                                       placeholder="generic" style="font-family:monospace;">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Échelle min.</label>
                                <input type="number" name="min_scale" class="form-control"
                                       value="{{ old('min_scale') }}" min="0" placeholder="0">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Échelle max.</label>
                                <input type="number" name="max_scale" class="form-control"
                                       value="{{ old('max_scale') }}" min="0" placeholder="5000000">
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
                                       value="{{ old('data_date') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Dernière mise à jour</label>
                                <input type="date" name="last_update_date" class="form-control"
                                       value="{{ old('last_update_date') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nombre d'entités</label>
                                <input type="number" name="feature_count" class="form-control"
                                       value="{{ old('feature_count') }}" min="0" placeholder="ex: 254">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">URL source</label>
                                <input type="url" name="source_url" class="form-control"
                                       value="{{ old('source_url') }}"
                                       placeholder="https://…">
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
                                       value="{{ old('bbox_min_x') }}" placeholder="-180">
                                @error('bbox_min_x')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold" style="font-size:12px;">Latitude min. (Sud)</label>
                                <input type="number" name="bbox_min_y" class="form-control @error('bbox_min_y') is-invalid @enderror"
                                       step="0.0000001" min="-90" max="90"
                                       value="{{ old('bbox_min_y') }}" placeholder="-90">
                                @error('bbox_min_y')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold" style="font-size:12px;">Longitude max. (Est)</label>
                                <input type="number" name="bbox_max_x" class="form-control @error('bbox_max_x') is-invalid @enderror"
                                       step="0.0000001" min="-180" max="180"
                                       value="{{ old('bbox_max_x') }}" placeholder="180">
                                @error('bbox_max_x')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold" style="font-size:12px;">Latitude max. (Nord)</label>
                                <input type="number" name="bbox_max_y" class="form-control @error('bbox_max_y') is-invalid @enderror"
                                       step="0.0000001" min="-90" max="90"
                                       value="{{ old('bbox_max_y') }}" placeholder="90">
                                @error('bbox_max_y')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="mt-2 text-muted" style="font-size:11px;">
                            <i class="bi bi-info-circle me-1"></i>Zone CEEAC par défaut : Lon 8°–36° / Lat -12°–12°
                        </div>
                    </div>
                </div>

                {{-- Fichier géospatial --}}
                <div class="sig-card mb-4">
                    <div class="sig-card-header">
                        <h6 class="sig-card-title"><i class="bi bi-file-earmark-zip me-2 text-ceeac"></i>Fichier de données (optionnel)</h6>
                    </div>
                    <div class="sig-card-body">
                        <div class="mb-0">
                            <label class="form-label fw-semibold">Fichier géospatial</label>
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
                                           id="is_public" value="1" @checked(old('is_public'))>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center p-3 rounded border bg-light">
                                <div>
                                    <div class="fw-semibold" style="font-size:13px;">Interrogeable</div>
                                    <div class="text-muted" style="font-size:11px;">GetFeatureInfo activé</div>
                                </div>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" name="is_queryable"
                                           id="is_queryable" value="1" @checked(old('is_queryable', true))>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center p-3 rounded border bg-light">
                                <div>
                                    <div class="fw-semibold" style="font-size:13px;">Téléchargeable</div>
                                    <div class="text-muted" style="font-size:11px;">WFS download autorisé</div>
                                </div>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" name="is_downloadable"
                                           id="is_downloadable" value="1" @checked(old('is_downloadable'))>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Aide workflow --}}
                <div class="sig-card mb-4" style="border-left:4px solid var(--ceeac-blue);">
                    <div class="sig-card-body">
                        <div class="fw-semibold mb-2" style="font-size:13px;">
                            <i class="bi bi-info-circle-fill text-ceeac me-1"></i> Workflow de publication
                        </div>
                        <div style="font-size:12px;color:#6b7280;line-height:1.6;">
                            La couche sera créée au statut <strong>Brouillon</strong>.
                            Vous pourrez ensuite la soumettre pour validation avant publication.
                        </div>
                        <div class="mt-3" style="font-size:11px;">
                            <div class="d-flex align-items-center gap-1 mb-1">
                                <span class="badge bg-secondary">Brouillon</span>
                                <i class="bi bi-arrow-right text-muted"></i>
                                <span class="badge bg-primary">Soumis</span>
                                <i class="bi bi-arrow-right text-muted"></i>
                                <span class="badge bg-warning text-dark">En révision</span>
                            </div>
                            <div class="d-flex align-items-center gap-1">
                                <i class="bi bi-arrow-right text-muted"></i>
                                <span class="badge bg-success">Validé</span>
                                <i class="bi bi-arrow-right text-muted"></i>
                                <span class="badge bg-info">Publié</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="sig-card">
                    <div class="sig-card-body d-flex flex-column gap-2">
                        <button type="submit" class="btn-ceeac w-100">
                            <i class="bi bi-save"></i> Enregistrer le brouillon
                        </button>
                        <a href="{{ route('layers.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-x"></i> Annuler
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </form>

    @push('scripts')
    <script>
        function layerForm() {
            return {};
        }
    </script>
    @endpush

</x-app-layout>
