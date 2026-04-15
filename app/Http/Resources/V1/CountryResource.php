<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CountryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'name'              => $this->name,
            'name_en'           => $this->name_en,
            'iso2'              => $this->iso2,
            'iso3'              => $this->iso3,
            'capital'           => $this->capital,
            'official_language' => $this->official_language,
            'currency_code'     => $this->currency_code,
            'area_km2'          => $this->area_km2,
            'population'        => $this->population,
            'is_member'         => $this->is_member,
            'centroid'          => $this->when(
                $this->centroid_lat !== null,
                ['lat' => $this->centroid_lat, 'lng' => $this->centroid_lng]
            ),
            'flag_url'          => "https://flagcdn.com/48x36/{$this->iso2_lower}.png",
        ];
    }
}
