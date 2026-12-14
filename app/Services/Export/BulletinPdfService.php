<?php

namespace App\Services\Export;

use App\Models\Deliberation;
use App\Models\Module;
use App\Services\Grading\GradingService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class BulletinPdfService
{
    public function __construct(private readonly GradingService $grading) {}

    public function generer(Deliberation $deliberation): Response
    {
        $deliberation->load(['etudiant', 'promotion.filiere', 'promotion.niveau', 'semestre', 'anneeAcademique', 'deliberePar']);

        $modules = Module::where('filiere_id', $deliberation->promotion->filiere_id)
            ->where('semestre_id', $deliberation->semestre_id)
            ->orderBy('code')
            ->get();

        $lignes = $modules->map(function (Module $m) use ($deliberation) {
            $note = $this->grading->noteRetenueParModule($deliberation->etudiant, $m, $deliberation->semestre);
            $elim = $m->note_eliminatoire !== null ? (float) $m->note_eliminatoire : null;
            $statut = match (true) {
                $note === null => 'Non noté',
                $elim !== null && $note < $elim => 'Éliminé',
                $note >= 10 => 'Validé',
                $note >= 7 => 'Compensable',
                default => 'Non validé',
            };

            return (object) [
                'module' => $m,
                'note' => $note,
                'statut' => $statut,
            ];
        });

        $pdf = Pdf::loadView('pdf.bulletin', [
            'deliberation' => $deliberation,
            'lignes' => $lignes,
        ])->setPaper('A4', 'portrait');

        $filename = sprintf('bulletin_%s_%s.pdf', $deliberation->etudiant->matricule, $deliberation->semestre->code);

        return $pdf->download($filename);
    }
}
