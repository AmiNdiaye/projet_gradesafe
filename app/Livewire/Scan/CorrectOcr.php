<?php

namespace App\Livewire\Scan;

use App\Enums\StatutFeuille;
use App\Enums\StatutNote;
use App\Models\Etudiant;
use App\Models\FeuilleNotes;
use App\Models\Inscription;
use App\Models\Note;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Correction OCR')]
class CorrectOcr extends Component
{
    public FeuilleNotes $feuille;

    /** @var array<int,array{etudiant_id:int,matricule:string,nom:string,note_cc:?string,note_exam:?string,note_id:?int}> */
    public array $lignes = [];

    public function mount(FeuilleNotes $feuille): void
    {
        $this->feuille = $feuille->load(['module', 'sessionExamen.promotion']);
        $this->chargerLignes();
    }

    private function chargerLignes(): void
    {
        $promotion = $this->feuille->sessionExamen?->promotion;
        $etudiants = Etudiant::query()
            ->when(
                $promotion,
                fn ($q) => $q->whereHas('inscriptions', fn ($qq) => $qq->where('promotion_id', $promotion->id)),
            )
            ->orderBy('nom')
            ->get(['id', 'matricule', 'nom', 'prenom']);

        $notesExistantes = Note::where('module_id', $this->feuille->module_id)
            ->where('session_examen_id', $this->feuille->session_examen_id)
            ->whereIn('etudiant_id', $etudiants->pluck('id'))
            ->get()
            ->keyBy('etudiant_id');

        $this->lignes = $etudiants->map(function (Etudiant $e) use ($notesExistantes) {
            $n = $notesExistantes->get($e->id);

            return [
                'etudiant_id' => $e->id,
                'matricule' => $e->matricule,
                'nom' => $e->prenom.' '.$e->nom,
                'note_cc' => $n?->note_cc !== null ? (string) $n->note_cc : null,
                'note_exam' => $n?->note_exam !== null ? (string) $n->note_exam : null,
                'note_id' => $n?->id,
                'verrouillee' => $n && $n->statut === StatutNote::Verrouille,
            ];
        })->all();
    }

    public function enregistrer(): void
    {
        DB::transaction(function () {
            $module = $this->feuille->module;
            foreach ($this->lignes as $row) {
                if (! empty($row['verrouillee'])) {
                    continue;
                }
                $cc = self::toNote($row['note_cc'] ?? null);
                $exam = self::toNote($row['note_exam'] ?? null);

                $note = Note::firstOrNew([
                    'etudiant_id' => $row['etudiant_id'],
                    'module_id' => $this->feuille->module_id,
                    'session_examen_id' => $this->feuille->session_examen_id,
                ]);
                $note->feuille_id = $this->feuille->id;
                $note->note_cc = $cc;
                $note->note_exam = $exam;
                $note->setRelation('module', $module);
                $note->recomputeMoyenne();
                if (! $note->exists || $note->statut === StatutNote::EnCorrection || $note->statut === StatutNote::Rejete) {
                    $note->statut = StatutNote::Brouillon->value;
                }
                $note->save();
            }

            $this->feuille->update(['statut' => StatutFeuille::Ready->value]);
        });

        $this->dispatch('toast', message: 'Notes enregistrées en brouillon.');
    }

    private static function toNote($raw): ?float
    {
        if ($raw === null || $raw === '') {
            return null;
        }
        $raw = str_replace(',', '.', (string) $raw);
        if (! is_numeric($raw)) {
            return null;
        }
        $v = round((float) $raw, 2);
        if ($v < 0 || $v > 20) {
            return null;
        }

        return $v;
    }

    public function render()
    {
        return view('livewire.scan.correct-ocr');
    }
}
