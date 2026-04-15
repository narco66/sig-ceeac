<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\CountryResource;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CountryController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $countries = Country::query()
            ->where('is_active', true)
            ->when($request->boolean('members_only', true), fn($q) => $q->where('is_member', true))
            ->orderBy('name')
            ->get();

        return CountryResource::collection($countries);
    }

    public function show(Country $country): CountryResource
    {
        abort_unless($country->is_active, 404);

        return new CountryResource($country);
    }
}
