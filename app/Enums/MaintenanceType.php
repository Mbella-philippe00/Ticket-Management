<?php

namespace App\Enums;

enum MaintenanceType: string
{
    case Preventive = 'preventive';
    case Corrective = 'corrective';
    case Upgrade = 'upgrade';

    public function label(): string
    {
        return match ($this) {
            self::Preventive => 'Préventive',
            self::Corrective => 'Corrective',
            self::Upgrade => 'Mise à niveau',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Preventive => 'info',
            self::Corrective => 'danger',
            self::Upgrade => 'success',
        };
    }
}
