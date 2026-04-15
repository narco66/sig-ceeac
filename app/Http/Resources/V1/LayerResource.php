<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LayerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'code'          => $this->code,
            'name'          => $this->name,
            'name_en'       => $this->name_en,
            'abstract'      => $this->abstract,
            'geometry_type' => $this->geometry_type,
            'source_type'   => $this->source_type,
            'status'        => $this->status,
            'is_public'     => $this->is_public,
            'is_queryable'  => $this->is_queryable,
            'is_downloadable' => $this->is_downloadable,
            'category'      => $this->whenLoaded('category', fn() => [
                'id'   => $this->category->id,
                'name' => $this->category->name,
            ]),
            'crs'           => $this->whenLoaded('crs', fn() => [
                'id'   => $this->crs->id,
                'code' => $this->crs->code,
                'name' => $this->crs->name,
            ]),
            'organisation'  => $this->whenLoaded('organisation', fn() => [
                'id'      => $this->organisation->id,
                'name'    => $this->organisation->name,
                'acronym' => $this->organisation->acronym,
            ]),
            'bbox' => $this->when($this->bbox_min_x !== null, [
                'min_x' => $this->bbox_min_x,
                'min_y' => $this->bbox_min_y,
                'max_x' => $this->bbox_max_x,
                'max_y' => $this->bbox_max_y,
            ]),
            'wms_url'       => $this->wmsUrl,
            'full_layer_name' => $this->when($this->geoserver_layer !== null, $this->fullLayerName),
            'data_date'     => $this->data_date?->toDateString(),
            'feature_count' => $this->feature_count,
            'updated_at'    => $this->updated_at?->toIso8601String(),
        ];
    }
}
