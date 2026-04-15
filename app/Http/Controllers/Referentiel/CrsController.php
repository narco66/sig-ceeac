<?php

namespace App\Http\Controllers\Referentiel;

use App\Http\Controllers\Controller;
use App\Models\CoordinateReferenceSystem;
use App\Models\SigLayer;
use Illuminate\Http\Request;

class CrsController extends Controller
{
    public function index(Request $request)
    {
        $crsList = CoordinateReferenceSystem::query()
            ->when($request->type, fn($q, $v) => $q->where('type', $v))
            ->when($request->search, fn($q, $v) => $q->where(function ($sq) use ($v) {
                $sq->where('name', 'ilike', "%$v%")
                   ->orWhere('code', 'ilike', "%$v%")
                   ->orWhere('srid', 'like', "%$v%");
            }))
            ->orderByDesc('is_default')
            ->orderBy('srid')
            ->paginate(30);

        $types = CoordinateReferenceSystem::select('type')->distinct()->pluck('type')->filter();

        return view('referentiels.projections.index', compact('crsList', 'types'));
    }

    public function show(CoordinateReferenceSystem $projection)
    {
        $layerCount = SigLayer::where('crs_id', $projection->id)->count();
        $layers     = SigLayer::where('crs_id', $projection->id)
            ->where('status', 'published')
            ->with('category')
            ->orderBy('name')
            ->limit(20)
            ->get();

        return view('referentiels.projections.show', compact('projection', 'layerCount', 'layers'));
    }

    public function create()
    {
        $this->authorize('manage-settings');
        return view('referentiels.projections.create');
    }

    public function store(Request $request)
    {
        $this->authorize('manage-settings');
        $validated = $request->validate([
            'srid'        => 'required|integer|unique:coordinate_reference_systems',
            'code'        => 'required|string|max:30|unique:coordinate_reference_systems',
            'name'        => 'required|string|max:200',
            'description' => 'nullable|string',
            'type'        => 'nullable|string|max:40',
            'datum'       => 'nullable|string|max:100',
            'unit'        => 'nullable|string|max:40',
            'area_of_use' => 'nullable|string|max:200',
            'is_default'  => 'boolean',
            'is_active'   => 'boolean',
        ]);

        $validated['is_default'] = $request->boolean('is_default');
        $validated['is_active']  = $request->boolean('is_active', true);

        if ($validated['is_default']) {
            CoordinateReferenceSystem::where('is_default', true)->update(['is_default' => false]);
        }

        CoordinateReferenceSystem::create($validated);

        return redirect()->route('referentiels.projections.index')
            ->with('success', 'Système de coordonnées créé.');
    }

    public function edit(CoordinateReferenceSystem $projection)
    {
        $this->authorize('manage-settings');
        return view('referentiels.projections.edit', compact('projection'));
    }

    public function update(Request $request, CoordinateReferenceSystem $projection)
    {
        $this->authorize('manage-settings');
        $validated = $request->validate([
            'srid'        => 'required|integer|unique:coordinate_reference_systems,srid,' . $projection->id,
            'code'        => 'required|string|max:30|unique:coordinate_reference_systems,code,' . $projection->id,
            'name'        => 'required|string|max:200',
            'description' => 'nullable|string',
            'type'        => 'nullable|string|max:40',
            'datum'       => 'nullable|string|max:100',
            'unit'        => 'nullable|string|max:40',
            'area_of_use' => 'nullable|string|max:200',
            'is_default'  => 'boolean',
            'is_active'   => 'boolean',
        ]);

        $validated['is_default'] = $request->boolean('is_default');
        $validated['is_active']  = $request->boolean('is_active');

        if ($validated['is_default']) {
            CoordinateReferenceSystem::where('is_default', true)
                ->where('id', '!=', $projection->id)
                ->update(['is_default' => false]);
        }

        $projection->update($validated);

        return redirect()->route('referentiels.projections.show', $projection)
            ->with('success', 'Système de coordonnées mis à jour.');
    }

    public function destroy(CoordinateReferenceSystem $projection)
    {
        $this->authorize('manage-settings');

        if (SigLayer::where('crs_id', $projection->id)->exists()) {
            return back()->with('error', 'Impossible de supprimer un SRC utilisé par des couches SIG.');
        }

        $projection->delete();
        return redirect()->route('referentiels.projections.index')
            ->with('success', 'Système de coordonnées supprimé.');
    }
}
