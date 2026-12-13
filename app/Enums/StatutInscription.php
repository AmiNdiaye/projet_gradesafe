<?php

namespace App\Enums;

enum StatutInscription: string
{
    case Inscrit = 'inscrit';
    case Demissionnaire = 'demissionnaire';
    case Diplome = 'diplome';

    public function label(): string
    {
        return match ($this) {
            self::Inscrit => 'Inscrit',
            self::Demissionnaire => 'Démissionnaire',
            self::Diplome => 'Diplômé',
        };
    }

    public static function values(): array
    {
        return array_map(fn (self $s) => $s->value, self::cases());
    }
}
