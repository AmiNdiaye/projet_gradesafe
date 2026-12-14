<?php

namespace App\Services\Export;

use App\Models\Deliberation;
use App\Models\Promotion;
use App\Models\Semestre;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class PvDeliberationPdfService
{
    public function generer(Promotion $promotion, Semestre $semestre): Response
    {
        $promotion->load(['filiere', 'niveau', 'anneeAcademique']);

        $deliberations = Deliberation::where('promotion_id', $promotion->id)
            ->where('semestre_id', $semestre->id)
            ->with(['etudiant'])
            ->get()
            ->sortBy('etudiant.nom');

        $pdf = Pdf::loadView('pdf.pv-deliberation', [
            'promotion' => $promotion,
            'semestre' => $semestre,
            'deliberations' => $deliberations,
            'date' => now(),
        ])->setPaper('A4', 'landscape');

        $filename = sprintf(
            'pv_%s_%s_%s.pdf',
            $promotion->filiere->code,
            $promotion->niveau->code,
            $semestre->code
        );

        return $pdf->download($filename);
    }
}
