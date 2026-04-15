<?php

namespace App\Traits;

use App\Enums\WorkflowStatus;
use App\Models\WorkflowHistory;
use Illuminate\Support\Facades\Auth;

trait HasWorkflow
{
    /**
     * Transition the model to a new workflow status.
     *
     * @throws \InvalidArgumentException
     */
    public function transitionWorkflowTo(WorkflowStatus $newStatus, ?string $comment = null): void
    {
        $currentStatus = WorkflowStatus::from($this->status);

        if (! $currentStatus->canTransitionTo($newStatus)) {
            throw new \InvalidArgumentException(
                "Transition invalide: {$currentStatus->label()} → {$newStatus->label()}"
            );
        }

        $oldStatus    = $this->status;
        $this->status = $newStatus->value;

        // Set timestamps for special statuses
        if ($newStatus === WorkflowStatus::Validated) {
            $this->validated_by = Auth::id();
            $this->validated_at = now();
        }
        if ($newStatus === WorkflowStatus::Published) {
            $this->publication_date ??= now()->toDateString();
        }

        $this->save();

        WorkflowHistory::create([
            'workflowable_type' => get_class($this),
            'workflowable_id'   => $this->id,
            'user_id'           => Auth::id(),
            'from_status'       => $oldStatus,
            'to_status'         => $newStatus->value,
            'comment'           => $comment,
            'transitioned_at'   => now(),
        ]);
    }

    public function isPublished(): bool
    {
        return $this->status === WorkflowStatus::Published->value;
    }

    public function isDraft(): bool
    {
        return $this->status === WorkflowStatus::Draft->value;
    }

    public function isValidated(): bool
    {
        return $this->status === WorkflowStatus::Validated->value;
    }

    public function statusLabel(): string
    {
        return WorkflowStatus::from($this->status)->label();
    }

    public function statusColor(): string
    {
        return WorkflowStatus::from($this->status)->color();
    }

    public function statusIcon(): string
    {
        return WorkflowStatus::from($this->status)->icon();
    }

    public function workflowHistory()
    {
        return $this->morphMany(WorkflowHistory::class, 'workflowable')
                    ->orderByDesc('transitioned_at');
    }

    public function allowedTransitions(): array
    {
        return WorkflowStatus::from($this->status)->allowedTransitions();
    }
}
