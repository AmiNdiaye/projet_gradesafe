<?php

namespace App\Services\Ocr;

class OcrResult
{
    public function __construct(
        public readonly string $texteBrut,
        public readonly int $confiance = 100,
    ) {}
}
