<?php

namespace App\Enums;

enum StatutNote: string
{
    case Brouillon = 'brouillon';
    case Soumis = 'soumis';
    case ValideFiliere = 'valide_filiere';
    case Verrouille = 'verrouille';
    case Rejete = 'rejete';
    case EnCorrection = 'en_correction';

    public function label(): string
    {
        return match ($this) {
            self::Brouillon => 'Brouillon',
            self::Soumis => 'Soumis',
            self::ValideFiliere => 'Validé filière',
            self::Verrouille => 'Verrouillé',
            self::Rejete => 'Rejeté',
            self::EnCorrection => 'En correction',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Brouillon => 'slate',
            self::Soumis => 'amber',
            self::ValideFiliere => 'blue',
            self::Verrouille => 'green',
            self::Rejete => 'red',
            self::EnCorrection => 'orange',
        };
    }

    public function isImmutable(): bool
    {
        return $this === self::Verrouille;
    }
}
