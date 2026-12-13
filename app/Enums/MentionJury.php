<?php

namespace App\Enums;

enum MentionJury: string
{
    case Passable = 'passable';
    case AssezBien = 'assez_bien';
    case Bien = 'bien';
    case TresBien = 'tres_bien';

    public function label(): string
    {
        return match ($this) {
            self::Passable => 'Passable',
            self::AssezBien => 'Assez bien',
            self::Bien => 'Bien',
            self::TresBien => 'Très bien',
        };
    }

    public static function fromMoyenne(float $moyenne): ?self
    {
        return match (true) {
            $moyenne >= 16 => self::TresBien,
            $moyenne >= 14 => self::Bien,
            $moyenne >= 12 => self::AssezBien,
            $moyenne >= 10 => self::Passable,
            default => null,
        };
    }
}
