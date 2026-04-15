<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\DatasetResource;
use App\Models\Dataset;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DatasetController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $datasets = Dataset::query()
            ->where('status', 'published')
            ->with(['category:id,name', 'owner:id,name', 'countries:id,name,iso2'])
            ->when($request->input('format'), fn($q, $v) => $q->where('format', $v))
            ->when($request->input('access_type'), fn($q, $v) => $q->where('access_type', $v))
            ->when($request->input('search'), fn($q, $v) =>
                $q->where(fn($s) =>
                    $s->where('title', 'ilike', "%{$v}%")
                      ->orWhere('code', 'ilike', "%{$v}%")
                      ->orWhere('description', 'ilike', "%{$v}%")
                )
            )
            ->latest()
            ->paginate($request->integer('per_page', 25));

        return DatasetResource::collection($datasets);
    }

    public function show(Dataset $dataset): DatasetResource
    {
        abort_unless($dataset->status === 'published', 404);

        $dataset->load(['category', 'owner:id,name', 'countries:id,name,iso2', 'organisation:id,name,acronym']);

        return new DatasetResource($dataset);
    }
}
