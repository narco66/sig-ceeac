<?php

namespace App\Http\Controllers;

use App\Enums\WorkflowStatus;
use App\Http\Requests\SigLayerRequest;
use App\Models\CoordinateReferenceSystem;
use App\Models\Country;
use App\Models\LayerCategory;
use App\Models\Organisation;
use App\Models\SensitivityLevel;
use App\Models\SigLayer;
use Illuminate\Http\Request;

class SigLayerController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', SigLayer::class);

        $query = SigLayer::with(['category', 'owner', 'organisation', 'sensitivityLevel'])
            ->orderByDesc('updated_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('geometry_type')) {
            $query->where('geometry_type', $request->geometry_type);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'ilike', "%{$s}%")
                  ->orWhere('code', 'ilike', "%{$s}%")
                  ->orWhere('abstract', 'ilike', "%{$s}%");
            });
        }

        $layers     = $query->paginate(20)->withQueryString();
        $categories = LayerCategory::orderBy('name')->get();
        $statuses   = WorkflowStatus::cases();
        $geometryTypes = ['POINT', 'LINESTRING', 'POLYGON', 'MULTIPOINT', 'MULTILINESTRING', 'MULTIPOLYGON', 'RASTER'];

        return view('layers.index', compact('layers', 'categories', 'statuses', 'geometryTypes'));
    }

    public function create()
    {
        $this->authorize('create', SigLayer::class);

        return view('layers.create', $this->formData());
    }

    public function store(SigLayerRequest $request)
    {
        $this->authorize('create', SigLayer::class);

        $data = $request->validated();
        $countries = $data['countries'] ?? [];
        unset($data['countries']);

        $data['owner_id'] = auth()->id();
        $data['status']   = WorkflowStatus::Draft->value;
        $data['is_public']       = $request->boolean('is_public');
        $data['is_queryable']    = $request->boolean('is_queryable');
        $data['is_downloadable'] = $request->boolean('is_downloadable');

        $layer = SigLayer::create($data);

        if ($countries) {
            $layer->countries()->sync($countries);
        }

        return redirect()->route('layers.show', $layer)
            ->with('success', "Couche SIG « {$layer->name} » créée avec succès.");
    }

    public function show(SigLayer $layer)
    {
        $this->authorize('view', $layer);

        $layer->load([
            'category.domain',
            'owner',
            'organisation',
            'crs',
            'sensitivityLevel',
            'countries',
            'workflowHistory.user',
        ]);

        return view('layers.show', compact('layer'));
    }

    public function edit(SigLayer $layer)
    {
        $this->authorize('update', $layer);

        return view('layers.edit', array_merge(['layer' => $layer], $this->formData()));
    }

    public function update(SigLayerRequest $request, SigLayer $layer)
    {
        $this->authorize('update', $layer);

        $data = $request->validated();
        $countries = $data['countries'] ?? [];
        unset($data['countries']);

        $data['is_public']       = $request->boolean('is_public');
        $data['is_queryable']    = $request->boolean('is_queryable');
        $data['is_downloadable'] = $request->boolean('is_downloadable');

        $layer->update($data);
        $layer->countries()->sync($countries);

        return redirect()->route('layers.show', $layer)
            ->with('success', "Couche SIG « {$layer->name} » mise à jour.");
    }

    public function destroy(SigLayer $layer)
    {
        $this->authorize('delete', $layer);

        $name = $layer->name;
        $layer->delete();

        return redirect()->route('layers.index')
            ->with('success', "Couche SIG « {$name} » supprimée.");
    }

    public function transition(Request $request, SigLayer $layer)
    {
        $this->authorize('transition', $layer);

        $request->validate([
            'transition' => 'required|string',
            'comment'    => 'nullable|string|max:1000',
        ]);

        $newStatus = WorkflowStatus::tryFrom($request->transition);
        if (! $newStatus) {
            return back()->with('error', "Statut « {$request->transition} » invalide.");
        }

        // Les contributors/readers peuvent uniquement soumettre leurs propres couches
        if ($request->user()->hasAnyRole(['contributor', 'reader'])
            && ! $request->user()->hasAnyPermission(['review-layers', 'validate-layers', 'publish-layers'])
            && $newStatus !== WorkflowStatus::Submitted) {
            abort(403, 'Vous pouvez uniquement soumettre votre propre couche.');
        }

        try {
            $layer->transitionWorkflowTo($newStatus, $request->comment);

            return back()->with('success', "Statut mis à jour : {$newStatus->label()}");
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // ── Helpers ─────────────────────────────────────────────────────────────

    private function formData(): array
    {
        return [
            'categories'       => LayerCategory::with('domain')->orderBy('name')->get(),
            'organisations'    => Organisation::orderBy('name')->get(),
            'crsList'          => CoordinateReferenceSystem::orderBy('name')->get(),
            'sensitivityLevels'=> SensitivityLevel::orderBy('access_level')->orderBy('name')->get(),
            'countries'        => Country::orderBy('name')->get(),
            'geometryTypes'    => ['POINT', 'LINESTRING', 'POLYGON', 'MULTIPOINT', 'MULTILINESTRING', 'MULTIPOLYGON', 'RASTER'],
            'sourceTypes'      => ['vector', 'raster', 'wms', 'wfs', 'csv', 'geojson'],
        ];
    }
}
