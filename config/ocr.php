<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Driver OCR
    |--------------------------------------------------------------------------
    |
    | Supported: "tesseract" (vrai OCR, nécessite le binaire Tesseract),
    |            "mock" (lit le fichier comme texte brut — pour démo locale
    |            sans installer Tesseract). La factory bascule automatiquement
    |            sur "mock" si le binaire est introuvable.
    */
    'driver' => env('OCR_DRIVER', 'tesseract'),

    /*
    |--------------------------------------------------------------------------
    | Chemin du binaire Tesseract
    |--------------------------------------------------------------------------
    |
    | Laragon inclut Tesseract dans PATH. Sur XAMPP, installer depuis :
    | https://github.com/UB-Mannheim/tesseract/wiki (tesseract-ocr-w64-setup.exe)
    | puis renseigner le chemin ici si pas dans PATH.
    */
    'binary_path' => env('OCR_BINARY_PATH', 'C:\\Program Files\\Tesseract-OCR\\tesseract.exe'),

    /*
    |--------------------------------------------------------------------------
    | Seuil de confiance
    |--------------------------------------------------------------------------
    |
    | En dessous, la feuille passe en statut "correction_needed" pour
    | relecture humaine côte à côte.
    */
    'confiance_min' => (int) env('OCR_CONFIANCE_MIN', 70),

    /*
    |--------------------------------------------------------------------------
    | Langues Tesseract
    |--------------------------------------------------------------------------
    */
    'langues' => env('OCR_LANGUES', 'fra+eng'),
];
