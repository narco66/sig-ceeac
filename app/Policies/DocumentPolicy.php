<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-documents');
    }

    public function view(User $user, Document $document): bool
    {
        if ($document->isPublished() && $document->access_type === 'open') {
            return true;
        }
        if ($user->hasPermissionTo('view-documents')) {
            if ($user->hasAnyRole(['reader', 'guest'])) {
                return $document->isPublished() || $document->uploaded_by === $user->id;
            }
            return true;
        }
        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create-documents');
    }

    public function update(User $user, Document $document): bool
    {
        if ($user->hasAnyRole(['super-admin', 'admin', 'validator'])) {
            return true;
        }
        return $user->hasPermissionTo('edit-documents') && $document->uploaded_by === $user->id;
    }

    public function delete(User $user, Document $document): bool
    {
        if ($user->hasAnyRole(['super-admin', 'admin'])) {
            return true;
        }
        return $user->hasPermissionTo('delete-documents')
            && $document->uploaded_by === $user->id
            && $document->isDraft();
    }

    public function transition(User $user, Document $document): bool
    {
        if ($user->hasAnyRole(['super-admin', 'admin'])) {
            return true;
        }
        if ($user->hasPermissionTo('submit-documents') && $document->uploaded_by === $user->id) {
            return true;
        }
        return $user->hasAnyPermission(['review-documents', 'validate-documents', 'publish-documents']);
    }

    public function download(User $user, Document $document): bool
    {
        if ($document->access_type === 'open' && $document->isPublished()) {
            return true;
        }
        if ($document->access_type === 'restricted') {
            return $user->hasAnyRole(['super-admin', 'admin', 'validator'])
                || $document->uploaded_by === $user->id;
        }
        if ($document->access_type === 'confidential') {
            return $user->hasAnyRole(['super-admin', 'admin']);
        }
        return $user->hasPermissionTo('download-documents');
    }
}
