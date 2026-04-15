<?php

namespace App\Http\Controllers\Referentiel;

use App\Http\Controllers\Controller;
use App\Models\AdministrativeLevel;
use App\Models\AdministrativeUnit;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class AdministrativeUnitController extends Controller implements HasMiddleware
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

    public function index(Request $request)
    {
        $query = AdministrativeUnit::with(['country', 'level', 'parent'])
            ->active()
            ->orderBy('name');

        if ($request->filled('country_id')) {
            $query->where('country_id', $request->country_id);
        }

        if ($request->filled('level_id')) {
            $query->where('level_id', $request->level_id);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'ilike', '%' . $request->search . '%')
                    ->orWhere('code', 'ilike', '%' . $request->search . '%')
                    ->orWhere('pcode', 'ilike', '%' . $request->search . '%');
            });
        }

        $units = $query->paginate(40)->withQueryString();

        $countries = Country::members()->orderBy('name')->get(['id', 'name', 'iso2']);
        $levels = AdministrativeLevel::orderBy('level')->get(['id', 'name', 'level']);

        return view('referentiels.unites.index', compact('units', 'countries', 'levels'));
    }

    public function show(AdministrativeUnit $unit)
    {
        $unit->load(['country', 'level', 'parent.level']);

        $children = $unit->children()
            ->with('level')
            ->orderBy('name')
            ->get();

        $ancestors = collect();
        $cursor = $unit->parent;

        while ($cursor) {
            $ancestors->prepend($cursor);
            $cursor = $cursor->parent()->with('level')->first();
        }

        return view('referentiels.unites.show', compact('unit', 'children', 'ancestors'));
    }
}
