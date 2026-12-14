<?php

namespace App\Exports;

use App\Models\Inscription;
use App\Models\Module;
use App\Models\Promotion;
use App\Models\Semestre;
use App\Services\Grading\GradingService;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class NotesRawExport implements FromArray, WithHeadings, WithStyles, WithTitle, ShouldAutoSize
{
    public function __construct(
        private readonly Promotion $promotion,
        private readonly Semestre $semestre,
        private readonly GradingService $grading,
    ) {}

    public function array(): array
    {
        $modules = Module::where('filiere_id', $this->promotion->filiere_id)
            ->where('semestre_id', $this->semestre->id)
            ->orderBy('code')
            ->get();

        $inscriptions = Inscription::where('promotion_id', $this->promotion->id)
            ->with('etudiant')
            ->get();

        $rows = [];
        foreach ($inscriptions as $inscription) {
            $etudiant = $inscription->etudiant;
            $row = [
                $etudiant->matricule,
                $etudiant->nom,
                $etudiant->prenom,
                $inscription->groupe ?: '',
            ];

            $totalPondere = 0.0;
            $totalCoeff = 0;
            foreach ($modules as $m) {
                $note = $this->grading->noteRetenueParModule($etudiant, $m, $this->semestre);
                $row[] = $note !== null ? number_format($note, 2, '.', '') : '';
                if ($note !== null) {
                    $coeff = (int) ($m->coefficient ?: 1);
                    $totalPondere += $note * $coeff;
                    $totalCoeff += $coeff;
                }
            }

            $moy = $totalCoeff > 0 ? round($totalPondere / $totalCoeff, 2) : null;
            $row[] = $moy !== null ? number_format($moy, 2, '.', '') : '';

            $rows[] = $row;
        }

        return $rows;
    }

    public function headings(): array
    {
        $modules = Module::where('filiere_id', $this->promotion->filiere_id)
            ->where('semestre_id', $this->semestre->id)
            ->orderBy('code')
            ->get();

        $headings = ['Matricule', 'Nom', 'Prénom', 'Groupe'];
        foreach ($modules as $m) {
            $headings[] = $m->code.' (c'.$m->coefficient.')';
        }
        $headings[] = 'Moyenne S';

        return $headings;
    }

    public function title(): string
    {
        return $this->promotion->filiere->code.'_'.$this->promotion->niveau->code.'_'.$this->semestre->code;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '135BEC']],
            ],
        ];
    }
}
