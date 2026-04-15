<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\AdministrativeUnitResource;
use App\Models\AdministrativeUnit;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AdminUnitController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $units = AdministrativeUnit::query()
            ->active()
            ->with(['country:id,name,iso2', 'level:id,name,level', 'parent:id,name,code'])
            ->when($request->input('country_id'), fn($q, $v) => $q->where('country_id', $v))
            ->when($request->input('level'), fn($q, $v) =>
                $q->whereHas('level', fn($l) => $l->where('level', $v))
            )
            ->when($request->input('parent_id'), fn($q, $v) => $q->where('parent_id', $v))
            ->when($request->input('search'), fn($q, $v) =>
                $q->where(fn($s) =>
                    $s->where('name', 'ilike', "%{$v}%")
                      ->orWhere('pcode', 'ilike', "%{$v}%")
                      ->orWhere('code', 'ilike', "%{$v}%")
                )
            )
            ->orderBy('name')
            ->paginate($request->integer('per_page', 50));

        return AdministrativeUnitResource::collection($units);
    }

    public function show(AdministrativeUnit $adminUnit): AdministrativeUnitResource
    {
        abort_unless($adminUnit->is_active, 404);

        $adminUnit->load(['country', 'level', 'parent:id,name,code,pcode']);

        return new AdministrativeUnitResource($adminUnit);
    }
}
