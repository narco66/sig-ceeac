<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrganisationRequest;
use App\Models\Country;
use App\Models\Organisation;
use Illuminate\Http\Request;

class OrganisationController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Organisation::class);

        $query = Organisation::with(['country', 'parent'])
            ->orderBy('name');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'ilike', "%{$s}%")
                  ->orWhere('acronym', 'ilike', "%{$s}%")
                  ->orWhere('city', 'ilike', "%{$s}%");
            });
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('country_id')) {
            $query->where('country_id', $request->country_id);
        }
        if ($request->boolean('inactive')) {
            $query->where('is_active', false);
        } else {
            $query->where('is_active', true);
        }

        $organisations = $query->paginate(20)->withQueryString();
        $countries     = Country::members()->orderBy('name')->get();
        $types         = $this->types();

        return view('organisations.index', compact('organisations', 'countries', 'types'));
    }

    public function create()
    {
        $this->authorize('create', Organisation::class);

        return view('organisations.create', $this->formData());
    }

    public function store(OrganisationRequest $request)
    {
        $this->authorize('create', Organisation::class);

        $data             = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $org = Organisation::create($data);

        return redirect()->route('organisations.show', $org)
            ->with('success', "Organisation « {$org->name} » créée.");
    }

    public function show(Organisation $organisation)
    {
        $this->authorize('view', $organisation);

        $organisation->load(['country', 'parent', 'children', 'departments', 'users']);

        return view('organisations.show', compact('organisation'));
    }

    public function edit(Organisation $organisation)
    {
        $this->authorize('update', $organisation);

        return view('organisations.edit', array_merge(['organisation' => $organisation], $this->formData($organisation)));
    }

    public function update(OrganisationRequest $request, Organisation $organisation)
    {
        $this->authorize('update', $organisation);

        $data              = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $organisation->update($data);

        return redirect()->route('organisations.show', $organisation)
            ->with('success', "Organisation « {$organisation->name} » mise à jour.");
    }

    public function destroy(Organisation $organisation)
    {
        $this->authorize('delete', $organisation);

        if ($organisation->children()->exists()) {
            return back()->with('error', 'Impossible de supprimer : des sous-organisations dépendent de cette organisation.');
        }

        $name = $organisation->name;
        $organisation->delete();

        return redirect()->route('organisations.index')
            ->with('success', "Organisation « {$name} » supprimée.");
    }

    // ── Helpers ─────────────────────────────────────────────────────────────

    private function formData(?Organisation $exclude = null): array
    {
        $parentsQuery = Organisation::orderBy('name');
        if ($exclude) {
            $parentsQuery->where('id', '!=', $exclude->id);
        }

        return [
            'countries' => Country::members()->orderBy('name')->get(),
            'parents'   => $parentsQuery->get(),
            'types'     => $this->types(),
        ];
    }

    private function types(): array
    {
        return [
            'international' => 'International',
            'regional'      => 'Régional',
            'national'      => 'National',
            'government'    => 'Gouvernemental',
            'ngo'           => 'ONG',
            'academic'      => 'Académique / Recherche',
            'private'       => 'Privé',
            'other'         => 'Autre',
        ];
    }
}
