<?php

namespace App\Enums;

enum ImportStatus: string
{
    case Pending    = 'pending';
    case Processing = 'processing';
    case Completed  = 'completed';
    case Failed     = 'failed';
    case Cancelled  = 'cancelled';

    public function label(): string
    {
        return match($this) {
            self::Pending    => 'En attente',
            self::Processing => 'En cours',
            self::Completed  => 'Terminé',
            self::Failed     => 'Échoué',
            self::Cancelled  => 'Annulé',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Pending    => 'secondary',
            self::Processing => 'primary',
            self::Completed  => 'success',
            self::Failed     => 'danger',
            self::Cancelled  => 'dark',
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::Pending    => 'bi-clock',
            self::Processing => 'bi-arrow-repeat',
            self::Completed  => 'bi-check-circle-fill',
            self::Failed     => 'bi-x-circle-fill',
            self::Cancelled  => 'bi-slash-circle',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this, [self::Completed, self::Failed, self::Cancelled]);
    }
}
