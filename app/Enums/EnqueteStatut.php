<?php

namespace App\Enums;

enum EnqueteStatut: string
{
    case Brouillon = 'brouillon';
    case Planifiee = 'planifiee';
    case EnCours = 'en_cours';
    case Cloturee = 'cloturee';
    case Publiee = 'publiee';

    public function label(): string
    {
        return match ($this) {
            self::Brouillon => 'Brouillon',
            self::Planifiee => 'Planifiée',
            self::EnCours => 'En cours',
            self::Cloturee => 'Clôturée',
            self::Publiee => 'Publiée',
        };
    }
}
