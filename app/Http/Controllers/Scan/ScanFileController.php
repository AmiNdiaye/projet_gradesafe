<?php

namespace App\Http\Controllers\Scan;

use App\Http\Controllers\Controller;
use App\Models\FeuilleNotes;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ScanFileController extends Controller
{
    public function show(FeuilleNotes $feuille): BinaryFileResponse
    {
        $user = auth()->user();
        abort_unless($user?->can('notes.scan') || $user?->can('etudiants.manage'), 403);

        $disk = Storage::disk('local');
        abort_unless($disk->exists($feuille->fichier_path), 404);

        return response()->file($disk->path($feuille->fichier_path));
    }
}
