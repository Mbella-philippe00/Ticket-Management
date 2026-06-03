<?php

namespace App\Enums;

enum TicketSource: string
{
    case Web = 'web';
    case Email = 'email';
    case Phone = 'phone';
    case Api = 'api';

    public function label(): string
    {
        return match ($this) {
            self::Web => 'Web',
            self::Email => 'Email',
            self::Phone => 'Téléphone',
            self::Api => 'API',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Web => 'heroicon-o-globe-alt',
            self::Email => 'heroicon-o-envelope',
            self::Phone => 'heroicon-o-phone',
            self::Api => 'heroicon-o-code-bracket',
        };
    }
}
