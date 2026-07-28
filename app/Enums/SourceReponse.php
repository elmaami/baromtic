<?php

namespace App\Enums;

enum SourceReponse: string
{
    case Web = 'web';
    case Mobile = 'mobile';
    case Cati = 'cati';
    case Terrain = 'terrain';

    public function label(): string
    {
        return match ($this) {
            self::Web => 'Formulaire web',
            self::Mobile => 'Application mobile / PWA',
            self::Cati => 'Entretien téléphonique (CATI)',
            self::Terrain => 'Enquête terrain',
        };
    }
}
