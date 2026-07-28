<?php

namespace App\Enums;

enum StatutRotation: string
{
    case Actif = 'actif';
    case Sortant = 'sortant';
    case Sorti = 'sorti';
    case Remplacant = 'remplacant';

    public function label(): string
    {
        return match ($this) {
            self::Actif => 'Actif',
            self::Sortant => 'En cours de sortie',
            self::Sorti => 'Sorti du panel',
            self::Remplacant => 'Remplaçant',
        };
    }
}
