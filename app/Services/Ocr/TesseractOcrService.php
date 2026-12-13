<?php

namespace App\Services\Ocr;

use thiagoalessio\TesseractOCR\TesseractOCR;

class TesseractOcrService implements OcrDriverInterface
{
    public function __construct(
        private readonly ?string $binaryPath = null,
        private readonly string $langues = 'fra+eng',
    ) {}

    public function run(string $fichierAbsolu): OcrResult
    {
        $ocr = new TesseractOCR($fichierAbsolu);
        if ($this->binaryPath && file_exists($this->binaryPath)) {
            $ocr->executable($this->binaryPath);
        }
        $ocr->lang(...explode('+', $this->langues));
        $texte = $ocr->run();

        // thiagoalessio ne renvoie pas directement une confiance ; on en pose
        // une par défaut selon la densité de chiffres repérés dans le texte
        // (heuristique simple adaptée aux feuilles de notes).
        $confiance = self::estimerConfiance($texte);

        return new OcrResult($texte, $confiance);
    }

    private static function estimerConfiance(string $texte): int
    {
        if ($texte === '') {
            return 0;
        }
        $total = mb_strlen($texte);
        $chiffres = preg_match_all('/\d/', $texte);
        $ratio = $chiffres / max($total, 1);
        // Feuille de notes = beaucoup de chiffres attendus ; on tape haut au-delà de 10%.
        return (int) round(min(100, 60 + $ratio * 400));
    }
}
