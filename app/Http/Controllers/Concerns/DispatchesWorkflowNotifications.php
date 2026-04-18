<?php

namespace App\Http\Controllers\Concerns;

use App\Models\User;
use App\Notifications\WorkflowNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Notification;

trait DispatchesWorkflowNotifications
{
    /**
     * Envoie des notifications après une transition de workflow.
     *
     * - Si la nouvelle transition est "submitted"  → notifie les validateurs.
     * - Sinon                                       → notifie le propriétaire de la ressource.
     * Dans les deux cas on n'envoie pas une notification à l'acteur lui-même.
     */
    protected function notifyWorkflowTransition(
        Model   $entity,
        string  $entityType,
        string  $entityName,
        string  $fromStatus,
        string  $toStatus,
        User    $actor,
        ?string $comment = null,
    ): void {
        $notification = new WorkflowNotification(
            $entityType,
            $entity->id,
            $entityName,
            $fromStatus,
            $toStatus,
            $actor->name,
            $comment,
        );

        if ($toStatus === 'submitted') {
            // Notifier tous les utilisateurs ayant le droit de valider ce type d'entité
            $permission = match ($entityType) {
                'layer'    => 'validate-layers',
                'dataset'  => 'validate-datasets',
                'document' => 'validate-documents',
                default    => null,
            };

            if ($permission) {
                $validators = User::permission($permission)
                    ->where('id', '!=', $actor->id)
                    ->where('is_active', true)
                    ->get();

                Notification::send($validators, $notification);
            }
        } else {
            // Notifier le propriétaire (créateur) de la ressource
            // Les modèles utilisent des champs différents : owner_id (layer/dataset) ou uploaded_by (document)
            $ownerId = $entity->owner_id ?? $entity->uploaded_by ?? $entity->user_id ?? null;
            if ($ownerId && $ownerId !== $actor->id) {
                $owner = User::find($ownerId);
                $owner?->notify($notification);
            }
        }
    }
}
