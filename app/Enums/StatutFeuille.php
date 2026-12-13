<?php

namespace App\Enums;

enum StatutFeuille: string
{
    case Uploaded = 'uploaded';
    case Processing = 'processing';
    case OcrDone = 'ocr_done';
    case CorrectionNeeded = 'correction_needed';
    case Ready = 'ready';
    case Error = 'error';

    public function label(): string
    {
        return match ($this) {
            self::Uploaded => 'En attente',
            self::Processing => 'OCR en cours',
            self::OcrDone => 'OCR terminé',
            self::CorrectionNeeded => 'Correction requise',
            self::Ready => 'Prêt à soumettre',
            self::Error => 'Erreur',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Uploaded => 'slate',
            self::Processing => 'blue',
            self::OcrDone => 'indigo',
            self::CorrectionNeeded => 'amber',
            self::Ready => 'green',
            self::Error => 'red',
        };
    }
}
