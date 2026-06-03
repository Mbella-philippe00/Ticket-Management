<?php

namespace App\Enums;

enum TicketType: string
{
    case Incident = 'incident';
    case Request = 'request';
    case Problem = 'problem';
    case Change = 'change';

    public function label(): string
    {
        return match ($this) {
            self::Incident => 'Incident',
            self::Request => 'Demande',
            self::Problem => 'Problème',
            self::Change => 'Changement',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Incident => 'danger',
            self::Request => 'info',
            self::Problem => 'warning',
            self::Change => 'success',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Incident => 'heroicon-o-bolt',
            self::Request => 'heroicon-o-hand-raised',
            self::Problem => 'heroicon-o-exclamation-circle',
            self::Change => 'heroicon-o-arrow-path-rounded-square',
        };
    }
}
