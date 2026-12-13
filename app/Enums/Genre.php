<?php

namespace App\Enums;

enum Genre: string
{
    case M = 'M';
    case F = 'F';

    public function label(): string
    {
        return match ($this) {
            self::M => 'Masculin',
            self::F => 'Féminin',
        };
    }
}
