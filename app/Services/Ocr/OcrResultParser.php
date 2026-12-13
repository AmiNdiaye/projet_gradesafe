<?php

namespace App\Services\Ocr;

/**
 * Transforme le texte brut OCR en lignes structurées {matricule, cc, exam}.
 *
 * Formats reconnus par ligne :
 *   ETU000001;12;14
 *   ETU000001 12 14
 *   ETU000001,12.5,13
 *   ETU000001 | 12,5 | 13
 *
 * Les entêtes et les lignes sans matricule valide sont ignorés.
 */
class OcrResultParser
{
    public function parse(string $texte): array
    {
        $lignes = preg_split('/\r?\n/', trim($texte)) ?: [];
        $sorties = [];

        foreach ($lignes as $index => $ligne) {
            $ligne = trim($ligne);
            if ($ligne === '') {
                continue;
            }

            // Normaliser séparateurs → espace
            $norm = preg_replace('/[;,|\t]+/', ' ', $ligne);
            $norm = preg_replace('/\s+/', ' ', $norm);

            $tokens = explode(' ', $norm);
            if (count($tokens) < 2) {
                continue;
            }

            $matricule = strtoupper($tokens[0]);
            if (! preg_match('/^[A-Z0-9-]{3,}$/', $matricule)) {
                continue;
            }

            $cc = self::toNote($tokens[1] ?? null);
            $exam = self::toNote($tokens[2] ?? null);
            if ($cc === null && $exam === null) {
                continue;
            }

            $sorties[] = [
                'matricule' => $matricule,
                'note_cc' => $cc,
                'note_exam' => $exam,
                'ligne' => $index + 1,
            ];
        }

        return $sorties;
    }

    private static function toNote(?string $raw): ?float
    {
        if ($raw === null) {
            return null;
        }
        $raw = str_replace(',', '.', trim($raw));
        if (! is_numeric($raw)) {
            return null;
        }
        $note = round((float) $raw, 2);
        if ($note < 0 || $note > 20) {
            return null;
        }

        return $note;
    }
}
