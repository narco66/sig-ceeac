<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DatasetResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'code'             => $this->code,
            'title'            => $this->title,
            'description'      => $this->description,
            'keywords'         => $this->keywords ?? [],
            'lineage'          => $this->lineage,
            'data_quality'     => $this->data_quality,
            'format'           => $this->format,
            'access_type'      => $this->access_type,
            'language'         => $this->language,
            'license'          => $this->license,
            'source_organisation' => $this->source_organisation,
            'version'          => $this->version,
            'status'           => $this->status,
            'spatial_resolution_m' => $this->spatial_resolution_m,
            'feature_count'    => $this->feature_count,
            'bbox'             => $this->when(
                $this->bbox_min_x !== null,
                fn() => [
                    'min_x' => $this->bbox_min_x,
                    'min_y' => $this->bbox_min_y,
                    'max_x' => $this->bbox_max_x,
                    'max_y' => $this->bbox_max_y,
                ]
            ),
            'data_start_date'  => $this->data_start_date?->toDateString(),
            'data_end_date'    => $this->data_end_date?->toDateString(),
            'publication_date' => $this->publication_date?->toDateString(),
            'category'    => $this->whenLoaded('category', fn() => [
                'id'   => $this->category->id,
                'name' => $this->category->name,
            ]),
            'organisation' => $this->whenLoaded('organisation', fn() => $this->organisation ? [
                'id'      => $this->organisation->id,
                'name'    => $this->organisation->name,
                'acronym' => $this->organisation->acronym,
            ] : null),
            'owner'       => $this->whenLoaded('owner', fn() => [
                'id'   => $this->owner->id,
                'name' => $this->owner->name,
            ]),
            'countries'   => $this->whenLoaded('countries',
                fn() => $this->countries->map(fn($c) => ['iso2' => $c->iso2, 'name' => $c->name])
            ),
            'layers'      => $this->whenLoaded('layers',
                fn() => $this->layers->map(fn($l) => ['id' => $l->id, 'code' => $l->code, 'name' => $l->name])
            ),
            'file' => $this->when($this->file_path, fn() => [
                'name'      => $this->file_original_name,
                'mime_type' => $this->file_mime_type,
                'size_bytes'=> $this->file_size_bytes,
                'size_label'=> $this->file_size_human,
            ]),
            'download_count' => $this->download_count ?? 0,
            'view_count'     => $this->view_count ?? 0,
            'updated_at'     => $this->updated_at?->toIso8601String(),
            'created_at'     => $this->created_at?->toIso8601String(),
        ];
    }
}
