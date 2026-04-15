<?php

namespace App\Http\Controllers\Referentiel;

use App\Http\Controllers\Controller;
use App\Models\ThematicDomain;
use Illuminate\Http\Request;

class ThematicDomainController extends Controller
{
    public function index()
    {
        $domains = ThematicDomain::with('children')
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('referentiels.thematiques.index', compact('domains'));
    }

    public function show(ThematicDomain $thematique)
    {
        $thematique->load(['parent', 'children.children']);

        $layerCount = \App\Models\LayerCategory::where('domain_id', $thematique->id)
            ->withCount('layers')
            ->get()
            ->sum('layers_count');

        $categories = \App\Models\LayerCategory::with('children')
            ->where('domain_id', $thematique->id)
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->get();

        return view('referentiels.thematiques.show', compact('thematique', 'categories', 'layerCount'));
    }

    public function create()
    {
        $this->authorize('manage-settings');
        $parents = ThematicDomain::whereNull('parent_id')->orderBy('name')->get();
        return view('referentiels.thematiques.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $this->authorize('manage-settings');
        $validated = $request->validate([
            'code'        => 'required|string|max:20|unique:thematic_domains',
            'name'        => 'required|string|max:150',
            'name_en'     => 'nullable|string|max:150',
            'description' => 'nullable|string',
            'color_hex'   => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
            'icon'        => 'nullable|string|max:60',
            'parent_id'   => 'nullable|exists:thematic_domains,id',
            'sort_order'  => 'nullable|integer|min:0',
            'is_active'   => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        ThematicDomain::create($validated);

        return redirect()->route('referentiels.thematiques.index')
            ->with('success', 'Domaine thématique créé avec succès.');
    }

    public function edit(ThematicDomain $thematique)
    {
        $this->authorize('manage-settings');
        $parents = ThematicDomain::whereNull('parent_id')
            ->where('id', '!=', $thematique->id)
            ->orderBy('name')
            ->get();
        return view('referentiels.thematiques.edit', compact('thematique', 'parents'));
    }

    public function update(Request $request, ThematicDomain $thematique)
    {
        $this->authorize('manage-settings');
        $validated = $request->validate([
            'code'        => 'required|string|max:20|unique:thematic_domains,code,' . $thematique->id,
            'name'        => 'required|string|max:150',
            'name_en'     => 'nullable|string|max:150',
            'description' => 'nullable|string',
            'color_hex'   => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
            'icon'        => 'nullable|string|max:60',
            'parent_id'   => 'nullable|exists:thematic_domains,id',
            'sort_order'  => 'nullable|integer|min:0',
            'is_active'   => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $thematique->update($validated);

        return redirect()->route('referentiels.thematiques.show', $thematique)
            ->with('success', 'Domaine thématique mis à jour.');
    }

    public function destroy(ThematicDomain $thematique)
    {
        $this->authorize('manage-settings');

        if ($thematique->children()->exists()) {
            return back()->with('error', 'Impossible de supprimer un domaine ayant des sous-domaines.');
        }

        $thematique->delete();
        return redirect()->route('referentiels.thematiques.index')
            ->with('success', 'Domaine thématique supprimé.');
    }
}
