<?php

namespace App\Policies;

use App\Models\Organisation;
use App\Models\User;

class OrganisationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-organisations');
    }

    public function view(User $user, Organisation $organisation): bool
    {
        return $user->hasPermissionTo('view-organisations');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create-organisations');
    }

    public function update(User $user, Organisation $organisation): bool
    {
        return $user->hasPermissionTo('edit-organisations');
    }

    public function delete(User $user, Organisation $organisation): bool
    {
        return $user->hasPermissionTo('delete-organisations');
    }
}
