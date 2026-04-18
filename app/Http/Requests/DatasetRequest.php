<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DatasetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyPermission(['create-datasets', 'edit-datasets']);
    }

    public function rules(): array
    {
        $datasetId = $this->route('dataset')?->id ?? 'NULL';

        return [
            'title'                => 'required|string|max:250',
            'code'                 => "required|string|max:60|unique:datasets,code,{$datasetId}",
            'description'          => 'nullable|string|max:5000',
            'keywords'             => 'nullable|string|max:1000',   // virgule-séparés
            'lineage'              => 'nullable|string|max:5000',
            'data_quality'         => 'nullable|string|max:2000',
            'format'               => 'required|in:shapefile,geojson,gpkg,kml,kmz,csv,xlsx,geotiff,netcdf,wms,wfs,api,other',
            'access_type'          => 'required|in:open,restricted,confidential',
            'category_id'          => 'nullable|exists:layer_categories,id',
            'organisation_id'      => 'nullable|exists:organisations,id',
            'sensitivity_level_id' => 'nullable|exists:sensitivity_levels,id',
            'source_organisation'  => 'nullable|string|max:200',
            'license'              => 'nullable|string|max:100',
            'language'             => 'nullable|string|max:10',
            'data_start_date'      => 'nullable|date',
            'data_end_date'        => 'nullable|date|after_or_equal:data_start_date',
            'publication_date'     => 'nullable|date',
            'spatial_resolution_m' => 'nullable|numeric|min:0',
            'feature_count'        => 'nullable|integer|min:0',
            'bbox_min_x'           => 'nullable|numeric|between:-180,180',
            'bbox_min_y'           => 'nullable|numeric|between:-90,90',
            'bbox_max_x'           => 'nullable|numeric|between:-180,180',
            'bbox_max_y'           => 'nullable|numeric|between:-90,90',
            'countries'            => 'nullable|array',
            'countries.*'          => 'exists:countries,id',
            'layers'               => 'nullable|array',
            'layers.*'             => 'exists:sig_layers,id',
            // Fichier de données
            'dataset_file'         => 'nullable|file|max:102400',
        ];
    }

    public function attributes(): array
    {
        return [
            'title'        => 'titre',
            'code'         => 'code',
            'format'       => 'format',
            'access_type'  => 'type d\'accès',
            'dataset_file' => 'fichier de données',
            'keywords'     => 'mots-clés',
            'bbox_min_x'   => 'longitude minimale',
            'bbox_min_y'   => 'latitude minimale',
            'bbox_max_x'   => 'longitude maximale',
            'bbox_max_y'   => 'latitude maximale',
        ];
    }
}
