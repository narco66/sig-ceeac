<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdministrativeUnitResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'        => $this->id,
            'name'      => $this->name,
            'name_local' => $this->name_local,
            'code'      => $this->code,
            'pcode'     => $this->pcode,
            'country'   => $this->whenLoaded('country', fn() => [
                'id'   => $this->country->id,
                'name' => $this->country->name,
                'iso2' => $this->country->iso2,
            ]),
            'level'     => $this->whenLoaded('level', fn() => [
                'id'    => $this->level->id,
                'level' => $this->level->level,
                'name'  => $this->level->name,
            ]),
            'parent'    => $this->whenLoaded('parent', fn() => $this->parent ? [
                'id'   => $this->parent->id,
                'name' => $this->parent->name,
                'code' => $this->parent->code,
            ] : null),
            'centroid'  => $this->when($this->centroid_lat !== null, [
                'lat' => $this->centroid_lat,
                'lng' => $this->centroid_lng,
            ]),
            'area_km2'        => $this->area_km2,
            'population'      => $this->population,
            'population_year' => $this->population_year,
        ];
    }
}
