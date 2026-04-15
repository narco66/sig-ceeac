<?php

namespace App\Enums;

enum WorkflowStatus: string
{
    case Draft       = 'draft';
    case Submitted   = 'submitted';
    case UnderReview = 'under_review';
    case Validated   = 'validated';
    case Rejected    = 'rejected';
    case Published   = 'published';
    case Archived    = 'archived';

    public function label(): string
    {
        return match($this) {
            self::Draft       => 'Brouillon',
            self::Submitted   => 'Soumis',
            self::UnderReview => 'En révision',
            self::Validated   => 'Validé',
            self::Rejected    => 'Rejeté',
            self::Published   => 'Publié',
            self::Archived    => 'Archivé',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Draft       => 'secondary',
            self::Submitted   => 'primary',
            self::UnderReview => 'warning',
            self::Validated   => 'success',
            self::Rejected    => 'danger',
            self::Published   => 'info',
            self::Archived    => 'dark',
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::Draft       => 'bi-pencil',
            self::Submitted   => 'bi-send',
            self::UnderReview => 'bi-eye',
            self::Validated   => 'bi-check-circle',
            self::Rejected    => 'bi-x-circle',
            self::Published   => 'bi-globe',
            self::Archived    => 'bi-archive',
        };
    }

    /**
     * @return WorkflowStatus[]
     */
    public function allowedTransitions(): array
    {
        return match($this) {
            self::Draft       => [self::Submitted],
            self::Submitted   => [self::UnderReview, self::Rejected, self::Draft],
            self::UnderReview => [self::Validated, self::Rejected],
            self::Validated   => [self::Published, self::Archived],
            self::Rejected    => [self::Draft],
            self::Published   => [self::Archived],
            self::Archived    => [self::Published],
        };
    }

    public function canTransitionTo(self $target): bool
    {
        return in_array($target, $this->allowedTransitions(), true);
    }
}
