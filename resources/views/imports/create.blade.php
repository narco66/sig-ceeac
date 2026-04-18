<x-app-layout>
    @php $title = 'Nouvel import de données'; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Imports', 'url' => route('imports.index')],
        ['label' => 'Nouvel import'],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-cloud-upload-fill me-2 text-ceeac"></i>Nouvel import de données
            </h1>
            <p class="sig-page-subtitle">Intégrez un fichier géospatial dans la base PostGIS</p>
        </div>
        <a href="{{ route('imports.index') }}" class="btn-ceeac-outline">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    <form method="POST" action="{{ route('imports.store') }}" enctype="multipart/form-data"
          x-data="importForm()">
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
                            <div class="col-12">
                                <label class="form-label fw-semibold">Nom de l'import <span class="text-danger">*</span></label>
                                <input type="text" name="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name') }}"
                                       placeholder="ex: Import frontières 2026 – Cameroun">
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">Couche SIG cible (optionnel)</label>
                                <select name="sig_layer_id" class="form-select">
                                    <option value="">— Créer une nouvelle table —</option>
                                    @foreach($layers as $layer)
                                        <option value="{{ $layer->id }}" @selected(old('sig_layer_id') == $layer->id)>
                                            {{ $layer->name }} ({{ $layer->code }})
                                        </option>
                                    @endforeach
                                </select>
                                <div class="text-muted mt-1" style="font-size:11px;">
                                    Si une couche est sélectionnée, les données seront importées dans la table associée.
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Table cible personnalisée</label>
                                <input type="text" name="target_table" class="form-control"
                                       value="{{ old('target_table') }}"
                                       placeholder="ma_table"
                                       style="font-family:monospace;"
                                       pattern="[a-z][a-z0-9_]*">
                                <div class="text-muted mt-1" style="font-size:11px;">
                                    Lettres minuscules, chiffres et _ uniquement
                                </div>
                                @error('target_table')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Fichier source --}}
                <div class="sig-card mb-4">
                    <div class="sig-card-header">
                        <h6 class="sig-card-title"><i class="bi bi-file-earmark-arrow-up me-2 text-ceeac"></i>Fichier source</h6>
                    </div>
                    <div class="sig-card-body">
                        <div class="row g-3">
                            {{-- Format --}}
                            <div class="col-12">
                                <label class="form-label fw-semibold">Format <span class="text-danger">*</span></label>
                                <div class="row g-2">
                                    @foreach($formats as $key => $fmt)
                                    <div class="col-6 col-md-4">
                                        <label class="d-block cursor-pointer">
                                            <input type="radio" name="source_format" value="{{ $key }}"
                                                   x-model="format"
                                                   @checked(old('source_format', 'geojson') === $key)
                                                   class="d-none format-radio">
                                            <div class="p-3 rounded border text-center format-card"
                                                 :class="format === '{{ $key }}' ? 'border-primary bg-primary bg-opacity-10' : ''"
                                                 style="cursor:pointer;transition:all .15s;">
                                                <i class="bi {{ $fmt['icon'] }} d-block fs-4 mb-1 text-ceeac"></i>
                                                <div class="fw-semibold" style="font-size:12px;">{{ $fmt['label'] }}</div>
                                                <div class="text-muted" style="font-size:10px;">{{ $fmt['ext'] }}</div>
                                            </div>
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                                @error('source_format')<div class="text-danger mt-1" style="font-size:13px;">{{ $message }}</div>@enderror
                            </div>

                            {{-- Fichier --}}
                            <div class="col-12">
                                <label class="form-label fw-semibold">Fichier <span class="text-danger">*</span></label>
                                <input type="file" name="source_file"
                                       class="form-control @error('source_file') is-invalid @enderror"
                                       :accept="acceptedExtensions"
                                       required>
                                @error('source_file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="text-muted mt-1" style="font-size:11px;">
                                    Taille maximale : 100 Mo
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Options CSV (visibles uniquement si format = csv) --}}
                <div class="sig-card mb-4" x-show="format === 'csv'" x-transition>
                    <div class="sig-card-header">
                        <h6 class="sig-card-title"><i class="bi bi-table me-2 text-ceeac"></i>Options CSV</h6>
                    </div>
                    <div class="sig-card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Délimiteur</label>
                                <select name="csv_delimiter" class="form-select">
                                    <option value="," @selected(old('csv_delimiter', ',') === ',')>Virgule (,)</option>
                                    <option value=";" @selected(old('csv_delimiter') === ';')>Point-virgule (;)</option>
                                    <option value="	" @selected(old('csv_delimiter') === "\t")>Tabulation</option>
                                    <option value="|" @selected(old('csv_delimiter') === '|')>Pipe (|)</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Colonne longitude <span class="text-danger">*</span></label>
                                <input type="text" name="csv_lon_column" class="form-control"
                                       value="{{ old('csv_lon_column', 'longitude') }}"
                                       placeholder="longitude">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Colonne latitude <span class="text-danger">*</span></label>
                                <input type="text" name="csv_lat_column" class="form-control"
                                       value="{{ old('csv_lat_column', 'latitude') }}"
                                       placeholder="latitude">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Encodage</label>
                                <select name="csv_encoding" class="form-select">
                                    <option value="UTF-8" @selected(old('csv_encoding', 'UTF-8') === 'UTF-8')>UTF-8</option>
                                    <option value="ISO-8859-1" @selected(old('csv_encoding') === 'ISO-8859-1')>ISO-8859-1 (Latin-1)</option>
                                    <option value="Windows-1252" @selected(old('csv_encoding') === 'Windows-1252')>Windows-1252</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Options géospatiales --}}
                <div class="sig-card mb-4">
                    <div class="sig-card-header">
                        <h6 class="sig-card-title"><i class="bi bi-globe me-2 text-ceeac"></i>Paramètres géospatiaux</h6>
                    </div>
                    <div class="sig-card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">EPSG / SRID source</label>
                                <input type="number" name="srid" class="form-control"
                                       value="{{ old('srid', 4326) }}" min="1">
                                <div class="text-muted mt-1" style="font-size:11px;">
                                    4326 = WGS84 (GPS) · 32632–32636 = UTM Zone 32–36
                                </div>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">Type de géométrie attendu (optionnel)</label>
                                <select name="geometry_type" class="form-select">
                                    <option value="">— Auto-détection —</option>
                                    @foreach(['POINT','MULTIPOINT','LINESTRING','MULTILINESTRING','POLYGON','MULTIPOLYGON'] as $gt)
                                        <option value="{{ $gt }}" @selected(old('geometry_type') === $gt)>{{ $gt }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ── Colonne latérale ── --}}
            <div class="col-lg-4">

                {{-- Formats supportés --}}
                <div class="sig-card mb-4" style="border-left:4px solid var(--ceeac-blue);">
                    <div class="sig-card-body">
                        <div class="fw-semibold mb-3" style="font-size:13px;">
                            <i class="bi bi-info-circle-fill text-ceeac me-1"></i> Formats supportés
                        </div>
                        <div class="d-flex flex-column gap-2" style="font-size:12px;">
                            <div><span class="badge bg-success me-1">GeoJSON</span> Direct — insertion PostGIS native</div>
                            <div><span class="badge bg-success me-1">CSV</span> Avec colonnes lat/lon explicites</div>
                            <div><span class="badge bg-warning text-dark me-1">Shapefile</span> ZIP avec .shp/.dbf/.prj — nécessite GDAL</div>
                            <div><span class="badge bg-warning text-dark me-1">GeoPackage</span> Nécessite GDAL/ogr2ogr</div>
                            <div><span class="badge bg-warning text-dark me-1">KML</span> Nécessite GDAL/ogr2ogr</div>
                        </div>
                    </div>
                </div>

                {{-- Conseils --}}
                <div class="sig-card mb-4">
                    <div class="sig-card-header">
                        <h6 class="sig-card-title"><i class="bi bi-lightbulb me-2 text-ceeac"></i>Conseils</h6>
                    </div>
                    <div class="sig-card-body" style="font-size:12px;color:#6b7280;line-height:1.7;">
                        <ul class="ps-3 mb-0">
                            <li>Préférez <strong>GeoJSON</strong> pour les données vectorielles simples.</li>
                            <li>Pour un Shapefile, zippez les fichiers <code>.shp</code>, <code>.dbf</code> et <code>.prj</code>.</li>
                            <li>Le SRID source doit correspondre au système de coordonnées du fichier.</li>
                            <li>Les données seront reprojetées en <strong>EPSG:4326</strong> si besoin.</li>
                            <li>L'import se lance en arrière-plan — surveillez la progression.</li>
                        </ul>
                    </div>
                </div>

                {{-- Action --}}
                <div class="sig-card">
                    <div class="sig-card-body d-flex flex-column gap-2">
                        <button type="submit" class="btn-ceeac w-100">
                            <i class="bi bi-cloud-upload"></i> Lancer l'import
                        </button>
                        <a href="{{ route('imports.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-x"></i> Annuler
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </form>

    @push('scripts')
    <script>
    function importForm() {
        return {
            format: '{{ old('source_format', 'geojson') }}',
            get acceptedExtensions() {
                const map = {
                    geojson:   '.geojson,.json',
                    csv:       '.csv',
                    shapefile: '.zip',
                    gpkg:      '.gpkg',
                    kml:       '.kml,.kmz',
                };
                return map[this.format] || '*';
            }
        };
    }
    </script>
    @endpush

</x-app-layout>
