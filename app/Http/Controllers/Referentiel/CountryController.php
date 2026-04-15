<?php

namespace App\Http\Controllers\Referentiel;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Dataset;
use App\Models\SigLayer;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class CountryController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware(fn($request, $next) =>
                $request->user()->hasPermissionTo('view-countries')
                    ? $next($request)
                    : abort(403, 'Acces non autorise.')
            ),
        ];
    }

    public function index()
    {
        $countries = Country::members()
            ->withCount(['organisations', 'administrativeUnits'])
            ->orderBy('name')
            ->get();

        return view('referentiels.pays.index', compact('countries'));
    }

    public function show(Country $country)
    {
        $country->load([
            'administrativeLevels' => fn($q) => $q->orderBy('level'),
            'organisations' => fn($q) => $q->orderBy('name')->limit(20),
        ]);

        $level1Units = $country->administrativeUnits()
            ->whereNull('parent_id')
            ->with('level')
            ->orderBy('name')
            ->get();

        $stats = [
            'units_total' => $country->administrativeUnits()->count(),
            'orgs' => $country->organisations()->count(),
            'layers' => SigLayer::whereHas(
                'countries',
                fn($q) => $q->where('countries.id', $country->id)
            )->published()->count(),
            'datasets' => Dataset::whereHas(
                'countries',
                fn($q) => $q->where('countries.id', $country->id)
            )->where('status', 'published')->count(),
        ];

        return view('referentiels.pays.show', compact('country', 'level1Units', 'stats'));
    }
}
