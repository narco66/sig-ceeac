<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DocumentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'description' => $this->description,
            'type'        => $this->type,
            'language'    => $this->language,
            'access_type' => $this->access_type,
            'status'      => $this->status,
            'reference'   => $this->reference,
            'publication_date' => $this->publication_date?->toDateString(),
            'file_name'   => $this->file_name,
            'file_mime'   => $this->file_mime,
            'file_size_label' => $this->fileSizeLabel,
            'download_count'  => $this->download_count,
            'download_url'    => $this->when(
                $this->status === 'published' && $this->access_type === 'open',
                fn() => route('documents.download', $this->id)
            ),
            'domain'      => $this->whenLoaded('domain', fn() => [
                'id'   => $this->domain->id,
                'name' => $this->domain->name,
            ]),
            'uploaded_by' => $this->whenLoaded('uploadedBy', fn() => [
                'id'   => $this->uploadedBy->id,
                'name' => $this->uploadedBy->name,
            ]),
            'updated_at'  => $this->updated_at?->toIso8601String(),
        ];
    }
}
