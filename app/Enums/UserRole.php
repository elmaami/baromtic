<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Enqueteur = 'enqueteur';
    case Operateur = 'operateur';
    case Public = 'public';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrateur',
            self::Enqueteur => 'Enquêteur',
            self::Operateur => 'Opérateur',
            self::Public => 'Grand public',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
