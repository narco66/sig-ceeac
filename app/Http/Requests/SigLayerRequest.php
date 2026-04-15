<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SigLayerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyPermission(['create-layers', 'edit-layers']);
    }

    public function rules(): array
    {
        $layerId = $this->route('layer')?->id ?? 'NULL';

        return [
            'category_id'          => 'nullable|exists:layer_categories,id',
            'organisation_id'      => 'nullable|exists:organisations,id',
            'crs_id'               => 'nullable|exists:coordinate_reference_systems,id',
            'sensitivity_level_id' => 'nullable|exists:sensitivity_levels,id',
            'code'                 => "required|string|max:50|unique:sig_layers,code,{$layerId}",
            'name'                 => 'required|string|max:255',
            'name_en'              => 'nullable|string|max:255',
            'abstract'             => 'nullable|string|max:5000',
            'geometry_type'        => 'required|in:POINT,LINESTRING,POLYGON,MULTIPOINT,MULTILINESTRING,MULTIPOLYGON,RASTER',
            'source_type'          => 'required|in:vector,raster,wms,wfs,csv,geojson',
            'geoserver_workspace'  => 'nullable|string|max:100',
            'geoserver_store'      => 'nullable|string|max:100',
            'geoserver_layer'      => 'nullable|string|max:100',
            'default_style'        => 'nullable|string|max:100',
            'is_public'            => 'boolean',
            'is_queryable'         => 'boolean',
            'is_downloadable'      => 'boolean',
            'min_scale'            => 'nullable|integer|min:0',
            'max_scale'            => 'nullable|integer|min:0',
            'data_date'            => 'nullable|date',
            'last_update_date'     => 'nullable|date',
            'source_url'           => 'nullable|url|max:500',
            'countries'            => 'nullable|array',
            'countries.*'          => 'exists:countries,id',
        ];
    }

    public function attributes(): array
    {
        return [
            'category_id'          => 'catégorie',
            'crs_id'               => 'système de référence',
            'sensitivity_level_id' => 'niveau de sensibilité',
            'code'                 => 'code',
            'name'                 => 'nom',
            'geometry_type'        => 'type de géométrie',
            'source_type'          => 'type de source',
        ];
    }
}
