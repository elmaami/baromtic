<?php

namespace App\Enums;

enum TypeQuestion: string
{
    case ChoixUnique = 'choix_unique';
    case ChoixMultiple = 'choix_multiple';
    case EchelleLikert = 'echelle_likert';
    case Numerique = 'numerique';
    case TexteLibre = 'texte_libre';
    case Booleen = 'booleen';

    public function label(): string
    {
        return match ($this) {
            self::ChoixUnique => 'Choix unique',
            self::ChoixMultiple => 'Choix multiple',
            self::EchelleLikert => 'Échelle de Likert',
            self::Numerique => 'Numérique',
            self::TexteLibre => 'Texte libre',
            self::Booleen => 'Oui / Non',
        };
    }
}
