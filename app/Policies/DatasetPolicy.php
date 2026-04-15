<?php

namespace App\Policies;

use App\Models\Dataset;
use App\Models\User;

class DatasetPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-datasets');
    }

    public function view(User $user, Dataset $dataset): bool
    {
        if ($dataset->isPublished() && $dataset->access_type === 'open') {
            return true;
        }
        if ($user->hasPermissionTo('view-datasets')) {
            if ($user->hasAnyRole(['reader', 'guest'])) {
                return $dataset->isPublished() || $dataset->owner_id === $user->id;
            }
            return true;
        }
        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create-datasets');
    }

    public function update(User $user, Dataset $dataset): bool
    {
        if ($user->hasAnyRole(['super-admin', 'admin', 'validator'])) {
            return true;
        }
        return $user->hasPermissionTo('edit-datasets') && $dataset->owner_id === $user->id;
    }

    public function delete(User $user, Dataset $dataset): bool
    {
        if ($user->hasAnyRole(['super-admin', 'admin'])) {
            return true;
        }
        return $user->hasPermissionTo('delete-datasets')
            && $dataset->owner_id === $user->id
            && $dataset->isDraft();
    }

    public function transition(User $user, Dataset $dataset): bool
    {
        if ($user->hasAnyRole(['super-admin', 'admin'])) {
            return true;
        }
        if ($user->hasPermissionTo('submit-datasets') && $dataset->owner_id === $user->id) {
            return true;
        }
        return $user->hasAnyPermission(['review-datasets', 'validate-datasets', 'publish-datasets']);
    }

    public function download(User $user, Dataset $dataset): bool
    {
        if ($dataset->access_type === 'open' && $dataset->isPublished()) {
            return true;
        }
        return $user->hasPermissionTo('download-datasets');
    }
}
