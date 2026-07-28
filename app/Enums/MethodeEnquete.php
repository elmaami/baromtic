<?php

namespace App\Enums;

enum MethodeEnquete: string
{
    case Cati = 'cati';
    case Web = 'web';
    case Terrain = 'terrain';
    case Mixte = 'mixte';

    public function label(): string
    {
        return match ($this) {
            self::Cati => 'CATI (téléphone)',
            self::Web => 'Web / auto-administré',
            self::Terrain => 'Terrain (face-à-face)',
            self::Mixte => 'Mixte',
        };
    }
}
