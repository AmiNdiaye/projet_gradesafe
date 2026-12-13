<?php

namespace App\Services\Grading;

use App\Enums\DecisionJury;
use App\Enums\MentionJury;
use App\Enums\TypeSession;
use App\Models\Etudiant;
use App\Models\Module;
use App\Models\Note;
use App\Models\Semestre;
use Illuminate\Support\Collection;

class GradingService
{
    public function __construct(
        private readonly float $seuilValidation = 10.0,
        private readonly float $seuilCompensation = 7.0,
    ) {
    }

    public function noteRetenueParModule(Etudiant $etudiant, Module $module, Semestre $semestre): ?float
    {
        $notes = Note::query()
            ->where('etudiant_id', $etudiant->id)
            ->where('module_id', $module->id)
            ->whereHas('sessionExamen', fn ($q) => $q->where('semestre_id', $semestre->id))
            ->with('sessionExamen')
            ->get()
            ->filter(fn (Note $n) => $n->moyenne !== null);

        if ($notes->isEmpty()) {
            return null;
        }

        $normale = $notes->first(fn (Note $n) => $n->sessionExamen?->type === TypeSession::Normale);
        $rattrapage = $notes->first(fn (Note $n) => $n->sessionExamen?->type === TypeSession::Rattrapage);

        if ($normale && $rattrapage) {
            return max((float) $normale->moyenne, (float) $rattrapage->moyenne);
        }

        return (float) ($normale?->moyenne ?? $rattrapage?->moyenne);
    }

    public function moyenneSemestre(Etudiant $etudiant, Semestre $semestre, Collection $modules): ?float
    {
        $totalPondere = 0.0;
        $totalCoeff = 0;

        foreach ($modules as $module) {
            $note = $this->noteRetenueParModule($etudiant, $module, $semestre);
            if ($note === null) {
                continue;
            }
            $coeff = (int) ($module->coefficient ?: 1);
            $totalPondere += $note * $coeff;
            $totalCoeff += $coeff;
        }

        if ($totalCoeff === 0) {
            return null;
        }

        return round($totalPondere / $totalCoeff, 2);
    }

    public function statsModules(Etudiant $etudiant, Semestre $semestre, Collection $modules): array
    {
        $valides = 0;
        $compensables = 0;
        $eliminatoires = 0;
        $sansNote = 0;

        foreach ($modules as $module) {
            $note = $this->noteRetenueParModule($etudiant, $module, $semestre);

            if ($note === null) {
                $sansNote++;

                continue;
            }

            $seuilElim = $module->note_eliminatoire !== null ? (float) $module->note_eliminatoire : null;
            if ($seuilElim !== null && $note < $seuilElim) {
                $eliminatoires++;

                continue;
            }

            if ($note >= $this->seuilValidation) {
                $valides++;
            } elseif ($note >= $this->seuilCompensation) {
                $compensables++;
            }
        }

        return compact('valides', 'compensables', 'eliminatoires', 'sansNote');
    }

    public function decision(Etudiant $etudiant, Semestre $semestre, Collection $modules): array
    {
        $moyenne = $this->moyenneSemestre($etudiant, $semestre, $modules);
        $stats = $this->statsModules($etudiant, $semestre, $modules);
        $total = $modules->count();

        if ($moyenne === null || $stats['sansNote'] === $total) {
            return [
                'decision' => null,
                'mention' => null,
                'moyenne' => null,
                'stats' => $stats,
                'raison' => 'Aucune note disponible',
            ];
        }

        $mention = MentionJury::fromMoyenne($moyenne);

        if ($stats['eliminatoires'] > 0) {
            return [
                'decision' => DecisionJury::Ajourne,
                'mention' => $mention,
                'moyenne' => $moyenne,
                'stats' => $stats,
                'raison' => sprintf('%d note(s) éliminatoire(s)', $stats['eliminatoires']),
            ];
        }

        if ($stats['sansNote'] > 0) {
            return [
                'decision' => null,
                'mention' => $mention,
                'moyenne' => $moyenne,
                'stats' => $stats,
                'raison' => sprintf('Notes incomplètes : %d/%d module(s) sans note', $stats['sansNote'], $total),
            ];
        }

        if ($stats['valides'] === $total) {
            return [
                'decision' => DecisionJury::Admis,
                'mention' => $mention,
                'moyenne' => $moyenne,
                'stats' => $stats,
                'raison' => 'Tous les modules validés',
            ];
        }

        if ($moyenne >= $this->seuilValidation && $stats['compensables'] > 0) {
            return [
                'decision' => DecisionJury::AdmisCompensation,
                'mention' => $mention,
                'moyenne' => $moyenne,
                'stats' => $stats,
                'raison' => sprintf('Compensation : moyenne ≥ %.1f, %d module(s) entre %.1f et %.1f', $this->seuilValidation, $stats['compensables'], $this->seuilCompensation, $this->seuilValidation),
            ];
        }

        if ($moyenne >= $this->seuilValidation && $stats['valides'] >= ($total - 1)) {
            return [
                'decision' => DecisionJury::AdmisDette,
                'mention' => $mention,
                'moyenne' => $moyenne,
                'stats' => $stats,
                'raison' => sprintf('%d module non validé reporté en dette', $total - $stats['valides']),
            ];
        }

        if ($moyenne < $this->seuilValidation) {
            return [
                'decision' => DecisionJury::Ajourne,
                'mention' => $mention,
                'moyenne' => $moyenne,
                'stats' => $stats,
                'raison' => sprintf('Moyenne %.2f < %.1f', $moyenne, $this->seuilValidation),
            ];
        }

        return [
            'decision' => DecisionJury::Ajourne,
            'mention' => $mention,
            'moyenne' => $moyenne,
            'stats' => $stats,
            'raison' => sprintf('%d module(s) non validé(s) sans compensation possible', $total - $stats['valides']),
        ];
    }
}
