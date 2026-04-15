<?php

namespace App\Policies;

use App\Models\SigLayer;
use App\Models\User;

class SigLayerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-layers');
    }

    public function view(User $user, SigLayer $layer): bool
    {
        if ($layer->is_public && $layer->isPublished()) {
            return true;
        }
        if ($user->hasPermissionTo('view-layers')) {
            // Readers/guests only see published layers unless they own it
            if ($user->hasAnyRole(['reader', 'guest'])) {
                return $layer->isPublished() || $layer->owner_id === $user->id;
            }
            return true;
        }
        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create-layers');
    }

    public function update(User $user, SigLayer $layer): bool
    {
        if ($user->hasAnyRole(['super-admin', 'admin', 'validator'])) {
            return true;
        }
        return $user->hasPermissionTo('edit-layers') && $layer->owner_id === $user->id;
    }

    public function delete(User $user, SigLayer $layer): bool
    {
        if ($user->hasAnyRole(['super-admin', 'admin'])) {
            return true;
        }
        return $user->hasPermissionTo('delete-layers')
            && $layer->owner_id === $user->id
            && $layer->isDraft();
    }

    public function transition(User $user, SigLayer $layer): bool
    {
        if ($user->hasAnyRole(['super-admin', 'admin'])) {
            return true;
        }
        // Submit own draft
        if ($user->hasPermissionTo('submit-layers') && $layer->owner_id === $user->id) {
            return true;
        }
        // Review / validate / publish
        return $user->hasAnyPermission(['review-layers', 'validate-layers', 'publish-layers']);
    }
}
