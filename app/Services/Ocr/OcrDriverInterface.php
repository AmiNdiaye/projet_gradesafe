<?php

namespace App\Services\Ocr;

interface OcrDriverInterface
{
    public function run(string $fichierAbsolu): OcrResult;
}
