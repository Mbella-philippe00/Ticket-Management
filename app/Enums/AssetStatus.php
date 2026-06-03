<?php

namespace App\Enums;

enum AssetStatus: string
{
    case InUse = 'in_use';
    case Available = 'available';
    case Maintenance = 'maintenance';
    case Retired = 'retired';

    public function label(): string
    {
        return match ($this) {
            self::InUse => 'En service',
            self::Available => 'Disponible',
            self::Maintenance => 'En maintenance',
            self::Retired => 'Retiré',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::InUse => 'success',
            self::Available => 'info',
            self::Maintenance => 'warning',
            self::Retired => 'danger',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::InUse => 'heroicon-o-check-circle',
            self::Available => 'heroicon-o-archive-box',
            self::Maintenance => 'heroicon-o-wrench-screwdriver',
            self::Retired => 'heroicon-o-trash',
        };
    }
}
