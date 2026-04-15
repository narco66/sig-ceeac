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
            'spatial_resolution_m' => 'nullable|numeric|min:0',
            'countries'            => 'nullable|array',
            'countries.*'          => 'exists:countries,id',
            'layers'               => 'nullable|array',
            'layers.*'             => 'exists:sig_layers,id',
        ];
    }

    public function attributes(): array
    {
        return [
            'title'       => 'titre',
            'code'        => 'code',
            'format'      => 'format',
            'access_type' => 'type d\'accès',
        ];
    }
}
