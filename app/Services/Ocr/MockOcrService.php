<?php

namespace App\Services\Ocr;

/**
 * Fallback OCR qui lit le fichier comme texte brut. Utile pour démontrer
 * la chaîne complète sans installer Tesseract : l'enseignant dépose un .txt
 * ou .csv de la forme "MATRICULE;CC;EXAM" par ligne, le job le parse exactement
 * comme s'il venait d'un vrai moteur OCR.
 */
class MockOcrService implements OcrDriverInterface
{
    public function run(string $fichierAbsolu): OcrResult
    {
        $contenu = @file_get_contents($fichierAbsolu);
        if ($contenu === false) {
            return new OcrResult('', 0);
        }

        // Si c'est un fichier binaire (image/pdf), on renvoie texte vide avec faible
        // confiance pour signaler qu'une saisie manuelle est nécessaire.
        if (! mb_check_encoding($contenu, 'UTF-8') && ! ctype_print(substr($contenu, 0, 100))) {
            return new OcrResult('', 10);
        }

        return new OcrResult($contenu, 100);
    }
}
