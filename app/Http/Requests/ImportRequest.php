<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyPermission(['import-data', 'manage-imports']);
    }

    public function rules(): array
    {
        return [
            'name'           => 'required|string|max:255',
            'sig_layer_id'   => 'nullable|exists:sig_layers,id',
            'source_format'  => 'required|in:geojson,csv,shapefile,gpkg,kml',
            'source_file'    => [
                'required', 'file', 'max:102400',
                // Accept geospatial + archive + tabular MIME types
                'mimetypes:application/json,application/geo+json,text/plain,' .
                    'text/csv,application/csv,text/x-csv,' .
                    'application/zip,application/x-zip-compressed,application/octet-stream,' .
                    'application/vnd.google-earth.kml+xml,application/vnd.google-earth.kmz,' .
                    'application/x-sqlite3,application/geopackage+sqlite3',
            ],
            'target_table'   => 'nullable|string|max:100|regex:/^[a-z][a-z0-9_]*$/',
            'geometry_type'  => 'nullable|in:POINT,LINESTRING,POLYGON,MULTIPOINT,MULTILINESTRING,MULTIPOLYGON',
            'srid'           => 'nullable|integer|min:1',
            // Options CSV
            'csv_delimiter'  => 'nullable|string|max:5',
            'csv_lon_column' => 'nullable|string|max:100',
            'csv_lat_column' => 'nullable|string|max:100',
            'csv_encoding'   => 'nullable|string|max:30',
        ];
    }

    public function attributes(): array
    {
        return [
            'name'          => 'nom du job',
            'source_format' => 'format source',
            'source_file'   => 'fichier source',
            'target_table'  => 'table cible',
            'srid'          => 'EPSG / SRID',
        ];
    }
}
