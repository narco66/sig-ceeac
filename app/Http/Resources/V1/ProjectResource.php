<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'code'             => $this->code,
            'title'            => $this->title,
            'description'      => $this->description,
            'status'           => $this->status,
            'priority'         => $this->priority,
            'is_public'        => $this->is_public,
            'progress_percent' => $this->progress_percent,
            'start_date'       => $this->start_date?->toDateString(),
            'end_date'         => $this->end_date?->toDateString(),
            'budget'           => $this->budget ? [
                'amount'   => $this->budget,
                'currency' => $this->currency_code,
            ] : null,
            'organisation'     => $this->whenLoaded('organisation', fn() => [
                'id'      => $this->organisation->id,
                'name'    => $this->organisation->name,
                'acronym' => $this->organisation->acronym,
            ]),
            'lead'             => $this->whenLoaded('leadUser', fn() => [
                'id'   => $this->leadUser->id,
                'name' => $this->leadUser->name,
            ]),
            'countries'        => $this->whenLoaded('countries',
                fn() => $this->countries->map(fn($c) => ['iso2' => $c->iso2, 'name' => $c->name])
            ),
            'updated_at'       => $this->updated_at?->toIso8601String(),
        ];
    }
}
