<?php

namespace App\Enums;

enum TicketStatus: string
{
    case Open = 'open';
    case InProgress = 'in_progress';
    case Pending = 'pending';
    case Resolved = 'resolved';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Ouvert',
            self::InProgress => 'En cours',
            self::Pending => 'En attente',
            self::Resolved => 'Résolu',
            self::Closed => 'Clôturé',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Open => 'info',
            self::InProgress => 'warning',
            self::Pending => 'gray',
            self::Resolved => 'success',
            self::Closed => 'danger',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Open => 'heroicon-o-inbox',
            self::InProgress => 'heroicon-o-arrow-path',
            self::Pending => 'heroicon-o-clock',
            self::Resolved => 'heroicon-o-check-circle',
            self::Closed => 'heroicon-o-lock-closed',
        };
    }

    public static function openStatuses(): array
    {
        return [self::Open, self::InProgress, self::Pending];
    }

    public static function closedStatuses(): array
    {
        return [self::Resolved, self::Closed];
    }
}
