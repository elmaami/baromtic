<?php

namespace App\Enums;

enum StatutReclamation: string
{
    case Ouverte = 'ouverte';
    case EnCours = 'en_cours';
    case Resolue = 'resolue';
    case Fermee = 'fermee';

    public function label(): string
    {
        return match ($this) {
            self::Ouverte => 'Ouverte',
            self::EnCours => 'En cours de traitement',
            self::Resolue => 'Résolue',
            self::Fermee => 'Fermée',
        };
    }
}
