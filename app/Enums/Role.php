<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'Admin';
    case ChefDepartement = 'ChefDepartement';
    case ChefFiliere = 'ChefFiliere';
    case Scolarite = 'Scolarite';
    case Enseignant = 'Enseignant';
    case Etudiant = 'Etudiant';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrateur',
            self::ChefDepartement => 'Chef de Département',
            self::ChefFiliere => 'Chef de Filière',
            self::Scolarite => 'Scolarité',
            self::Enseignant => 'Enseignant',
            self::Etudiant => 'Étudiant',
        };
    }

    public static function values(): array
    {
        return array_map(fn (self $r) => $r->value, self::cases());
    }
}
