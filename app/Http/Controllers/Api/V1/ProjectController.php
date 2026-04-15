<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ProjectResource;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProjectController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Project::query()
            ->with(['organisation:id,name,acronym', 'leadUser:id,name', 'countries:id,name,iso2'])
            ->when($request->input('status'), fn($q, $v) => $q->where('status', $v))
            ->when($request->input('search'), fn($q, $v) =>
                $q->where(fn($s) =>
                    $s->where('title', 'ilike', "%{$v}%")
                      ->orWhere('code', 'ilike', "%{$v}%")
                )
            )
            ->latest('updated_at')
            ->paginate($request->integer('per_page', 25));

        // Non-authentifié ou sans permission → uniquement les projets publics
        if (! $request->user()?->hasPermissionTo('view-projects')) {
            $query = Project::query()
                ->where('is_public', true)
                ->with(['organisation:id,name,acronym', 'leadUser:id,name', 'countries:id,name,iso2'])
                ->latest('updated_at')
                ->paginate($request->integer('per_page', 25));
        }

        return ProjectResource::collection($query);
    }

    public function show(Project $project): ProjectResource
    {
        $user = request()->user();

        // Contrôle d'accès : public ou membre ou permission
        $canView = $project->is_public
            || $user?->hasPermissionTo('view-projects')
            || $project->members()->where('user_id', $user?->id)->exists();

        abort_unless($canView, 403);

        $project->load(['organisation', 'leadUser', 'countries:id,name,iso2']);

        return new ProjectResource($project);
    }
}
