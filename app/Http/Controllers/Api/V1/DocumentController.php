<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\WorkflowStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\V1\DocumentResource;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DocumentController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $documents = Document::query()
            ->where('status', 'published')
            ->where('access_type', 'open')
            ->with(['domain:id,name', 'uploadedBy:id,name'])
            ->when($request->input('type'), fn($q, $v) => $q->where('type', $v))
            ->when($request->input('search'), fn($q, $v) =>
                $q->where(fn($s) =>
                    $s->where('title', 'ilike', "%{$v}%")
                      ->orWhere('reference', 'ilike', "%{$v}%")
                )
            )
            ->latest()
            ->paginate($request->integer('per_page', 25));

        return DocumentResource::collection($documents);
    }

    public function show(Document $document): DocumentResource
    {
        abort_unless($document->status === WorkflowStatus::Published, 404);

        $document->load(['domain:id,name', 'uploadedBy:id,name', 'organisation:id,name,acronym']);

        return new DocumentResource($document);
    }
}
