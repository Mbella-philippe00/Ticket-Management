<?php

namespace App\Enums;

enum AssetType: string
{
    case Computer = 'computer';
    case Laptop = 'laptop';
    case Printer = 'printer';
    case Server = 'server';
    case Network = 'network';
    case Phone = 'phone';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Computer => 'Ordinateur fixe',
            self::Laptop => 'Ordinateur portable',
            self::Printer => 'Imprimante',
            self::Server => 'Serveur',
            self::Network => 'Équipement réseau',
            self::Phone => 'Téléphone',
            self::Other => 'Autre',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Computer => 'heroicon-o-computer-desktop',
            self::Laptop => 'heroicon-o-device-tablet',
            self::Printer => 'heroicon-o-printer',
            self::Server => 'heroicon-o-server-stack',
            self::Network => 'heroicon-o-signal',
            self::Phone => 'heroicon-o-device-phone-mobile',
            self::Other => 'heroicon-o-cube',
        };
    }
}
