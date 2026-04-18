{{--
    Partial partagé par create.blade.php et edit.blade.php
    Variables attendues : $dataset (null pour create), $categories, $organisations,
    $sensitivityLevels, $countries, $layers, $formats, $accessTypes
--}}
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
                               value="{{ old('code', $dataset?->code) }}"
                               placeholder="CEEAC-DS-001" style="font-family:monospace;" maxlength="60">
                        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Titre <span class="text-danger">*</span></label>
                        <input type="text" name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $dataset?->title) }}"
                               placeholder="Titre complet du jeu de données">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="3"
                                  placeholder="Contenu, couverture géographique, usage prévu…">{{ old('description', $dataset?->description) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Mots-clés</label>
                        <input type="text" name="keywords" class="form-control"
                               value="{{ old('keywords', $dataset?->keywords_string) }}"
                               placeholder="forêt, biodiversité, Cameroun  (séparés par des virgules)">
                        <div class="form-text">Séparez les mots-clés par des virgules.</div>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Généalogie / Provenance <small class="text-muted fw-normal">(ISO 19115)</small></label>
                        <textarea name="lineage" class="form-control" rows="2"
                                  placeholder="Origine, traitement, transformations appliquées…">{{ old('lineage', $dataset?->lineage) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Qualité des données</label>
                        <textarea name="data_quality" class="form-control" rows="2"
                                  placeholder="Complétude, exactitude positionnelle, cohérence logique…">{{ old('data_quality', $dataset?->data_quality) }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Organisation source</label>
                        <input type="text" name="source_organisation" class="form-control"
                               value="{{ old('source_organisation', $dataset?->source_organisation) }}"
                               placeholder="IGN, CNIG…">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Licence</label>
                        <input type="text" name="license" class="form-control"
                               value="{{ old('license', $dataset?->license) }}"
                               placeholder="CC-BY 4.0, ODbL…">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Langue</label>
                        <select name="language" class="form-select">
                            <option value="fr" @selected(old('language', $dataset?->language ?? 'fr') === 'fr')>Français</option>
                            <option value="en" @selected(old('language', $dataset?->language) === 'en')>English</option>
                            <option value="pt" @selected(old('language', $dataset?->language) === 'pt')>Português</option>
                            <option value="ar" @selected(old('language', $dataset?->language) === 'ar')>العربية</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Format & Accès --}}
        <div class="sig-card mb-4">
            <div class="sig-card-header">
                <h6 class="sig-card-title"><i class="bi bi-tags me-2 text-ceeac"></i>Format & Classification</h6>
            </div>
            <div class="sig-card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Format <span class="text-danger">*</span></label>
                        <select name="format" class="form-select @error('format') is-invalid @enderror">
                            <option value="">— Sélectionner —</option>
                            @foreach($formats as $val => $label)
                                <option value="{{ $val }}" @selected(old('format', $dataset?->format) === $val)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('format')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Type d'accès <span class="text-danger">*</span></label>
                        <select name="access_type" class="form-select @error('access_type') is-invalid @enderror">
                            <option value="">— Sélectionner —</option>
                            @foreach($accessTypes as $val => $info)
                                <option value="{{ $val }}" @selected(old('access_type', $dataset?->access_type) === $val)>
                                    {{ $info['label'] }}
                                </option>
                            @endforeach
                        </select>
                        @error('access_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Résolution spatiale (m)</label>
                        <input type="number" name="spatial_resolution_m" class="form-control"
                               value="{{ old('spatial_resolution_m', $dataset?->spatial_resolution_m) }}"
                               step="0.0001" min="0" placeholder="30">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Catégorie</label>
                        <select name="category_id" class="form-select">
                            <option value="">— Aucune —</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    @selected(old('category_id', $dataset?->category_id) == $cat->id)>
                                    {{ $cat->name }}{{ $cat->domain ? ' ('.$cat->domain->name.')' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Niveau de sensibilité</label>
                        <select name="sensitivity_level_id" class="form-select">
                            <option value="">— Aucun —</option>
                            @foreach($sensitivityLevels as $lvl)
                                <option value="{{ $lvl->id }}"
                                    @selected(old('sensitivity_level_id', $dataset?->sensitivity_level_id) == $lvl->id)>
                                    {{ $lvl->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Organisation</label>
                        <select name="organisation_id" class="form-select">
                            <option value="">— Aucune —</option>
                            @foreach($organisations as $org)
                                <option value="{{ $org->id }}"
                                    @selected(old('organisation_id', $dataset?->organisation_id) == $org->id)>
                                    {{ $org->display_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Couverture temporelle --}}
        <div class="sig-card mb-4">
            <div class="sig-card-header">
                <h6 class="sig-card-title"><i class="bi bi-calendar-range me-2 text-ceeac"></i>Couverture temporelle</h6>
            </div>
            <div class="sig-card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Date de début</label>
                        <input type="date" name="data_start_date" class="form-control"
                               value="{{ old('data_start_date', $dataset?->data_start_date?->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Date de fin</label>
                        <input type="date" name="data_end_date" class="form-control @error('data_end_date') is-invalid @enderror"
                               value="{{ old('data_end_date', $dataset?->data_end_date?->format('Y-m-d')) }}">
                        @error('data_end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Date de publication</label>
                        <input type="date" name="publication_date" class="form-control"
                               value="{{ old('publication_date', $dataset?->publication_date?->format('Y-m-d')) }}">
                    </div>
                </div>
            </div>
        </div>

        {{-- Étendue spatiale (BBox) --}}
        <div class="sig-card mb-4">
            <div class="sig-card-header">
                <h6 class="sig-card-title"><i class="bi bi-bounding-box me-2 text-ceeac"></i>Étendue spatiale (BBox)</h6>
            </div>
            <div class="sig-card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold" style="font-size:12px;">Longitude min</label>
                        <input type="number" name="bbox_min_x" class="form-control @error('bbox_min_x') is-invalid @enderror"
                               value="{{ old('bbox_min_x', $dataset?->bbox_min_x) }}"
                               step="0.000001" min="-180" max="180" placeholder="-18.0">
                        @error('bbox_min_x')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold" style="font-size:12px;">Latitude min</label>
                        <input type="number" name="bbox_min_y" class="form-control @error('bbox_min_y') is-invalid @enderror"
                               value="{{ old('bbox_min_y', $dataset?->bbox_min_y) }}"
                               step="0.000001" min="-90" max="90" placeholder="-17.0">
                        @error('bbox_min_y')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold" style="font-size:12px;">Longitude max</label>
                        <input type="number" name="bbox_max_x" class="form-control @error('bbox_max_x') is-invalid @enderror"
                               value="{{ old('bbox_max_x', $dataset?->bbox_max_x) }}"
                               step="0.000001" min="-180" max="180" placeholder="28.0">
                        @error('bbox_max_x')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold" style="font-size:12px;">Latitude max</label>
                        <input type="number" name="bbox_max_y" class="form-control @error('bbox_max_y') is-invalid @enderror"
                               value="{{ old('bbox_max_y', $dataset?->bbox_max_y) }}"
                               step="0.000001" min="-90" max="90" placeholder="23.0">
                        @error('bbox_max_y')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-text mt-2">
                    <i class="bi bi-info-circle me-1"></i>Coordonnées WGS 84 (EPSG:4326). Couvre les 11 pays CEEAC : lon [-18, 28], lat [-17, 23].
                </div>
            </div>
        </div>

        {{-- Fichier de données --}}
        <div class="sig-card mb-4">
            <div class="sig-card-header">
                <h6 class="sig-card-title"><i class="bi bi-file-earmark-arrow-up me-2 text-ceeac"></i>Fichier de données</h6>
            </div>
            <div class="sig-card-body">
                @if($dataset && $dataset->hasFile())
                <div class="alert alert-info d-flex align-items-center gap-3 mb-3" style="font-size:13px;">
                    <i class="bi bi-file-earmark-check fs-4"></i>
                    <div>
                        <div class="fw-semibold">{{ $dataset->file_original_name }}</div>
                        <div class="text-muted">{{ $dataset->file_size_human }} — {{ $dataset->file_mime_type }}</div>
                    </div>
                    <a href="{{ route('datasets.download', $dataset) }}" class="btn btn-sm btn-outline-info ms-auto">
                        <i class="bi bi-download"></i>
                    </a>
                </div>
                <label class="form-label fw-semibold" style="font-size:13px;">Remplacer le fichier</label>
                @else
                <label class="form-label fw-semibold">Fichier de données</label>
                @endif
                <input type="file" name="dataset_file" class="form-control @error('dataset_file') is-invalid @enderror"
                       accept=".zip,.geojson,.json,.gpkg,.kml,.kmz,.csv,.xlsx,.tif,.tiff,.nc">
                @error('dataset_file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text">Formats acceptés : SHP (zip), GeoJSON, GeoPackage, KML/KMZ, CSV, Excel, GeoTIFF, NetCDF. Max 100 Mo.</div>

                <div class="row g-3 mt-1">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nombre d'entités / lignes</label>
                        <input type="number" name="feature_count" class="form-control"
                               value="{{ old('feature_count', $dataset?->feature_count) }}"
                               min="0" placeholder="ex: 12345">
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
                @php $selCountries = old('countries', $dataset?->countries?->pluck('id')->toArray() ?? []); @endphp
                <div class="row g-2">
                    @foreach($countries as $country)
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox"
                                   name="countries[]" value="{{ $country->id }}"
                                   id="c-{{ $country->id }}"
                                   @checked(in_array($country->id, $selCountries))>
                            <label class="form-check-label" for="c-{{ $country->id }}" style="font-size:13px;">
                                {{ $country->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Couches SIG associées --}}
        @if($layers->isNotEmpty())
        <div class="sig-card mb-4">
            <div class="sig-card-header">
                <h6 class="sig-card-title"><i class="bi bi-layers me-2 text-ceeac"></i>Couches SIG associées</h6>
            </div>
            <div class="sig-card-body">
                @php $selLayers = old('layers', $dataset?->layers?->pluck('id')->toArray() ?? []); @endphp
                <div class="row g-2">
                    @foreach($layers as $layer)
                    <div class="col-12 col-md-6">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox"
                                   name="layers[]" value="{{ $layer->id }}"
                                   id="l-{{ $layer->id }}"
                                   @checked(in_array($layer->id, $selLayers))>
                            <label class="form-check-label" for="l-{{ $layer->id }}" style="font-size:13px;">
                                {{ $layer->name }}
                                <span class="text-muted" style="font-size:11px;font-family:monospace;">({{ $layer->code }})</span>
                            </label>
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

        @if($dataset)
        <div class="sig-card mb-4" style="border-left:4px solid var(--ceeac-blue);">
            <div class="sig-card-body">
                <div class="fw-semibold mb-1" style="font-size:13px;">Statut actuel</div>
                <span class="badge bg-{{ $dataset->statusColor() }} fs-6">
                    <i class="bi {{ $dataset->statusIcon() }} me-1"></i>{{ $dataset->statusLabel() }}
                </span>
                <div class="mt-2 text-muted" style="font-size:11px;">v{{ $dataset->version }}</div>
            </div>
        </div>
        @else
        <div class="sig-card mb-4" style="border-left:4px solid var(--ceeac-blue);">
            <div class="sig-card-body" style="font-size:12px;color:#6b7280;">
                <div class="fw-semibold mb-1" style="font-size:13px;">
                    <i class="bi bi-info-circle-fill text-ceeac me-1"></i> Workflow
                </div>
                Créé au statut <strong>Brouillon</strong>. Soumettez-le ensuite pour validation avant publication.
            </div>
        </div>
        @endif

        <div class="sig-card">
            <div class="sig-card-body d-flex flex-column gap-2">
                <button type="submit" class="btn-ceeac w-100">
                    <i class="bi bi-save"></i>
                    {{ $dataset ? 'Enregistrer' : 'Créer le jeu de données' }}
                </button>
                <a href="{{ $dataset ? route('datasets.show', $dataset) : route('datasets.index') }}"
                   class="btn btn-outline-secondary w-100">
                    <i class="bi bi-x"></i> Annuler
                </a>
            </div>
        </div>

    </div>
</div>
