<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DatasetResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'code'        => $this->code,
            'title'       => $this->title,
            'description' => $this->description,
            'format'      => $this->format,
            'access_type' => $this->access_type,
            'language'    => $this->language,
            'version'     => $this->version,
            'status'      => $this->status,
            'category'    => $this->whenLoaded('category', fn() => [
                'id'   => $this->category->id,
                'name' => $this->category->name,
            ]),
            'owner'       => $this->whenLoaded('owner', fn() => [
                'id'   => $this->owner->id,
                'name' => $this->owner->name,
            ]),
            'countries'   => $this->whenLoaded('countries',
                fn() => $this->countries->map(fn($c) => ['iso2' => $c->iso2, 'name' => $c->name])
            ),
            'download_count' => $this->download_count ?? 0,
            'file_size_label' => $this->when($this->file_size_bytes, function () {
                $bytes = $this->file_size_bytes;
                if ($bytes >= 1048576) return round($bytes / 1048576, 1) . ' Mo';
                if ($bytes >= 1024)   return round($bytes / 1024, 1) . ' Ko';
                return $bytes . ' o';
            }),
            'published_at' => $this->published_at?->toIso8601String(),
            'updated_at'   => $this->updated_at?->toIso8601String(),
        ];
    }
}
