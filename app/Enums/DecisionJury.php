<?php

namespace App\Enums;

enum DecisionJury: string
{
    case Admis = 'admis';
    case AdmisCompensation = 'admis_compensation';
    case AdmisDette = 'admis_dette';
    case Ajourne = 'ajourne';
    case Redouble = 'redouble';

    public function label(): string
    {
        return match ($this) {
            self::Admis => 'Admis',
            self::AdmisCompensation => 'Admis par compensation',
            self::AdmisDette => 'Admis en dette',
            self::Ajourne => 'Ajourné',
            self::Redouble => 'Redouble',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Admis => 'green',
            self::AdmisCompensation => 'blue',
            self::AdmisDette => 'amber',
            self::Ajourne => 'orange',
            self::Redouble => 'red',
        };
    }
}
