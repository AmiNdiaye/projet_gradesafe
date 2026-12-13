<?php

namespace App\Services\Ocr;

class OcrFactory
{
    public static function make(): OcrDriverInterface
    {
        $driver = config('ocr.driver', 'tesseract');

        return match ($driver) {
            'mock' => new MockOcrService(),
            default => self::makeTesseractOrFallback(),
        };
    }

    private static function makeTesseractOrFallback(): OcrDriverInterface
    {
        $binary = config('ocr.binary_path');
        $tesseractDispo = $binary && file_exists($binary);

        if (! $tesseractDispo) {
            // Dernier essai : binaire dans PATH ?
            $via = @shell_exec(PHP_OS_FAMILY === 'Windows' ? 'where tesseract 2>NUL' : 'command -v tesseract 2>/dev/null');
            $tesseractDispo = ! empty(trim((string) $via));
        }

        if (! $tesseractDispo) {
            return new MockOcrService();
        }

        return new TesseractOcrService($binary, config('ocr.langues', 'fra+eng'));
    }
}
