<?php

namespace App\Http\Controllers\Referentiel;

use App\Http\Controllers\Controller;
use App\Models\LayerCategory;
use App\Models\ThematicDomain;
use Illuminate\Http\Request;

class LayerCategoryController extends Controller
{
    public function index(Request $request)
    {
        $domains = ThematicDomain::active()->get();

        $categories = LayerCategory::with(['domain', 'parent'])
            ->withCount('layers')
            ->when($request->domain_id, fn($q, $v) => $q->where('domain_id', $v))
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('referentiels.categories.index', compact('categories', 'domains'));
    }

    public function show(LayerCategory $category)
    {
        $category->load(['domain', 'parent', 'children.layers']);
        $category->loadCount('layers');

        $layers = $category->layers()
            ->with('organisation')
            ->where('status', 'published')
            ->orderBy('name')
            ->limit(20)
            ->get();

        return view('referentiels.categories.show', compact('category', 'layers'));
    }

    public function create()
    {
        $this->authorize('manage-settings');
        $domains  = ThematicDomain::active()->get();
        $parents  = LayerCategory::whereNull('parent_id')->orderBy('name')->get();
        return view('referentiels.categories.create', compact('domains', 'parents'));
    }

    public function store(Request $request)
    {
        $this->authorize('manage-settings');
        $validated = $request->validate([
            'code'       => 'required|string|max:20|unique:layer_categories',
            'name'       => 'required|string|max:150',
            'name_en'    => 'nullable|string|max:150',
            'description'=> 'nullable|string',
            'icon'       => 'nullable|string|max:60',
            'domain_id'  => 'nullable|exists:thematic_domains,id',
            'parent_id'  => 'nullable|exists:layer_categories,id',
            'sort_order' => 'nullable|integer|min:0',
            'is_active'  => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        LayerCategory::create($validated);

        return redirect()->route('referentiels.categories.index')
            ->with('success', 'Catégorie créée avec succès.');
    }

    public function edit(LayerCategory $category)
    {
        $this->authorize('manage-settings');
        $domains = ThematicDomain::active()->get();
        $parents = LayerCategory::whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->orderBy('name')
            ->get();
        return view('referentiels.categories.edit', compact('category', 'domains', 'parents'));
    }

    public function update(Request $request, LayerCategory $category)
    {
        $this->authorize('manage-settings');
        $validated = $request->validate([
            'code'       => 'required|string|max:20|unique:layer_categories,code,' . $category->id,
            'name'       => 'required|string|max:150',
            'name_en'    => 'nullable|string|max:150',
            'description'=> 'nullable|string',
            'icon'       => 'nullable|string|max:60',
            'domain_id'  => 'nullable|exists:thematic_domains,id',
            'parent_id'  => 'nullable|exists:layer_categories,id',
            'sort_order' => 'nullable|integer|min:0',
            'is_active'  => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $category->update($validated);

        return redirect()->route('referentiels.categories.show', $category)
            ->with('success', 'Catégorie mise à jour.');
    }

    public function destroy(LayerCategory $category)
    {
        $this->authorize('manage-settings');

        if ($category->children()->exists()) {
            return back()->with('error', 'Impossible de supprimer une catégorie ayant des sous-catégories.');
        }
        if ($category->layers()->exists()) {
            return back()->with('error', 'Impossible de supprimer une catégorie associée à des couches SIG.');
        }

        $category->delete();
        return redirect()->route('referentiels.categories.index')
            ->with('success', 'Catégorie supprimée.');
    }
}
