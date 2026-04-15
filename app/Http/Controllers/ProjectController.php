<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Country;
use App\Models\Organisation;
use App\Models\Project;
use App\Models\SigLayer;
use App\Models\ThematicDomain;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Project::class);

        $query = Project::with(['leadUser', 'organisation', 'domain'])
            ->orderByDesc('updated_at');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('title', 'ilike', "%{$s}%")
                  ->orWhere('code', 'ilike', "%{$s}%");
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $projects   = $query->paginate(20)->withQueryString();
        $statuses   = $this->statuses();
        $priorities = $this->priorities();

        return view('projects.index', compact('projects', 'statuses', 'priorities'));
    }

    public function create()
    {
        $this->authorize('create', Project::class);

        return view('projects.create', $this->formData());
    }

    public function store(ProjectRequest $request)
    {
        $this->authorize('create', Project::class);

        $data = $request->validated();
        $countries = $data['countries'] ?? [];
        $layers    = $data['layers'] ?? [];
        unset($data['countries'], $data['layers']);

        $data['lead_user_id'] = auth()->id();
        $data['is_public']    = $request->boolean('is_public');

        $project = Project::create($data);
        $project->countries()->sync($countries);
        $project->layers()->sync($layers);
        // Ajouter le créateur comme membre chef
        $project->members()->syncWithoutDetaching([
            auth()->id() => ['role' => 'lead'],
        ]);

        return redirect()->route('projects.show', $project)
            ->with('success', "Projet « {$project->title} » créé.");
    }

    public function show(Project $project)
    {
        $this->authorize('view', $project);

        $project->load([
            'leadUser',
            'organisation',
            'domain',
            'countries',
            'layers',
            'members',
            'documents' => fn($q) => $q->latest()->limit(5),
        ]);

        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $this->authorize('update', $project);

        return view('projects.edit', array_merge(['project' => $project], $this->formData()));
    }

    public function update(ProjectRequest $request, Project $project)
    {
        $this->authorize('update', $project);

        $data = $request->validated();
        $countries = $data['countries'] ?? [];
        $layers    = $data['layers'] ?? [];
        unset($data['countries'], $data['layers']);

        $data['is_public'] = $request->boolean('is_public');

        $project->update($data);
        $project->countries()->sync($countries);
        $project->layers()->sync($layers);

        return redirect()->route('projects.show', $project)
            ->with('success', "Projet « {$project->title} » mis à jour.");
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);

        $title = $project->title;
        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', "Projet « {$title} » supprimé.");
    }

    // ── Helpers ─────────────────────────────────────────────────────────────

    private function formData(): array
    {
        return [
            'organisations' => Organisation::active()->orderBy('name')->get(),
            'domains'       => ThematicDomain::active()->get(),
            'countries'     => Country::members()->orderBy('name')->get(),
            'layers'        => SigLayer::where('status', 'published')->orderBy('name')->get(),
            'statuses'      => $this->statuses(),
            'priorities'    => $this->priorities(),
        ];
    }

    private function statuses(): array
    {
        return [
            'draft'     => ['label' => 'Brouillon',  'color' => 'secondary'],
            'active'    => ['label' => 'Actif',       'color' => 'success'],
            'on_hold'   => ['label' => 'En pause',    'color' => 'warning'],
            'completed' => ['label' => 'Terminé',     'color' => 'info'],
            'cancelled' => ['label' => 'Annulé',      'color' => 'danger'],
            'archived'  => ['label' => 'Archivé',     'color' => 'dark'],
        ];
    }

    private function priorities(): array
    {
        return [
            'low'      => ['label' => 'Basse',    'color' => 'secondary'],
            'medium'   => ['label' => 'Moyenne',  'color' => 'primary'],
            'high'     => ['label' => 'Haute',    'color' => 'warning'],
            'critical' => ['label' => 'Critique', 'color' => 'danger'],
        ];
    }
}
