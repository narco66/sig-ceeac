<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\LayerResource;
use App\Models\SigLayer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class LayerController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $layers = SigLayer::query()
            ->published()
            ->public()
            ->with(['category:id,name', 'crs:id,code,name', 'organisation:id,name,acronym'])
            ->when($request->input('category_id'), fn($q, $v) => $q->where('category_id', $v))
            ->when($request->input('geometry_type'), fn($q, $v) => $q->where('geometry_type', $v))
            ->when($request->input('search'), fn($q, $v) =>
                $q->where(fn($s) =>
                    $s->where('name', 'ilike', "%{$v}%")
                      ->orWhere('code', 'ilike', "%{$v}%")
                      ->orWhere('abstract', 'ilike', "%{$v}%")
                )
            )
            ->latest('updated_at')
            ->paginate($request->integer('per_page', 25));

        return LayerResource::collection($layers);
    }

    public function show(SigLayer $layer): LayerResource
    {
        abort_unless($layer->is_public && $layer->status === 'published', 404);

        $layer->load(['category', 'crs', 'organisation', 'owner:id,name', 'countries:id,name,iso2']);

        return new LayerResource($layer);
    }
}
