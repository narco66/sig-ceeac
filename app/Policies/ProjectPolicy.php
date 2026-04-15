<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-projects');
    }

    public function view(User $user, Project $project): bool
    {
        if ($project->is_public) {
            return true;
        }
        if ($user->hasAnyRole(['super-admin', 'admin', 'validator'])) {
            return true;
        }
        if ($user->hasPermissionTo('view-projects')) {
            return $project->lead_user_id === $user->id
                || $project->members()->where('user_id', $user->id)->exists();
        }
        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create-projects');
    }

    public function update(User $user, Project $project): bool
    {
        if ($user->hasAnyRole(['super-admin', 'admin'])) {
            return true;
        }
        return $user->hasPermissionTo('edit-projects') && $project->lead_user_id === $user->id;
    }

    public function delete(User $user, Project $project): bool
    {
        if ($user->hasAnyRole(['super-admin', 'admin'])) {
            return true;
        }
        return $user->hasPermissionTo('delete-projects') && $project->lead_user_id === $user->id;
    }
}
