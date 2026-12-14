<?php

namespace App\Http\Controllers\Export;

use App\Exports\NotesRawExport;
use App\Http\Controllers\Controller;
use App\Models\Deliberation;
use App\Models\Promotion;
use App\Models\Semestre;
use App\Services\Export\BulletinPdfService;
use App\Services\Export\PvDeliberationPdfService;
use App\Services\Grading\GradingService;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportController extends Controller
{
    public function bulletin(Deliberation $deliberation, BulletinPdfService $service)
    {
        $user = auth()->user();

        $autorise = $user?->can('exports.bulletins')
            || ($user?->can('bulletins.download-own') && $deliberation->etudiant->user_id === $user->id);

        abort_unless($autorise, 403);

        return $service->generer($deliberation);
    }

    public function pvDeliberation(Promotion $promotion, Semestre $semestre, PvDeliberationPdfService $service)
    {
        abort_unless(auth()->user()?->can('exports.bulletins') || auth()->user()?->can('jurys.start'), 403);

        return $service->generer($promotion, $semestre);
    }

    public function notesBrutes(Promotion $promotion, Semestre $semestre, GradingService $grading): BinaryFileResponse
    {
        abort_unless(auth()->user()?->can('exports.raw-data'), 403);

        $filename = sprintf(
            'notes_%s_%s_%s.xlsx',
            $promotion->filiere->code,
            $promotion->niveau->code,
            $semestre->code
        );

        return Excel::download(new NotesRawExport($promotion, $semestre, $grading), $filename);
    }
}
