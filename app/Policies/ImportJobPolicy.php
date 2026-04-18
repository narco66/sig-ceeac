<?php

namespace App\Policies;

use App\Models\ImportJob;
use App\Models\User;

class ImportJobPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyPermission(['import-data', 'manage-imports']);
    }

    public function view(User $user, ImportJob $job): bool
    {
        return $user->hasPermissionTo('manage-imports')
            || $job->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyPermission(['import-data', 'manage-imports']);
    }

    public function cancel(User $user, ImportJob $job): bool
    {
        return ($user->hasPermissionTo('manage-imports') || $job->user_id === $user->id)
            && $job->canCancel();
    }

    public function delete(User $user, ImportJob $job): bool
    {
        return $user->hasPermissionTo('manage-imports')
            || ($job->user_id === $user->id && $job->status->isTerminal());
    }
}
