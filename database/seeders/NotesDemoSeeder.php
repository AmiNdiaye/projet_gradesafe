<?php

namespace Database\Seeders;

use App\Enums\StatutNote;
use App\Enums\TypeSession;
use App\Models\Module;
use App\Models\Promotion;
use App\Models\SessionExamen;
use App\Models\User;
use App\Models\Note;
use Illuminate\Database\Seeder;

class NotesDemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@gradesafe.local')->first();
        $adminId = $admin?->id;

        $promotions = Promotion::with(['inscriptions.etudiant'])->get();

        $compteur = 0;

        foreach ($promotions as $promotion) {
            if ($promotion->inscriptions->isEmpty()) {
                continue;
            }

            $modules = Module::where('filiere_id', $promotion->filiere_id)->get();

            foreach ($modules as $module) {
                // L'enseignant responsable du module soumet les notes ;
                // l'admin reste le fallback pour les modules sans responsable.
                $soumetteurId = $module->responsable_id ?? $adminId;

                $session = SessionExamen::where('promotion_id', $promotion->id)
                    ->where('semestre_id', $module->semestre_id)
                    ->where('type', TypeSession::Normale->value)
                    ->first();

                if (! $session) {
                    continue;
                }

                $poidsCc = (float) ($module->poids_cc ?? 0.4);
                $poidsExam = (float) ($module->poids_exam ?? 0.6);

                foreach ($promotion->inscriptions as $inscription) {
                    $cc = round(mt_rand(400, 1900) / 100, 2);
                    $exam = round(mt_rand(400, 1900) / 100, 2);
                    $moyenne = round($cc * $poidsCc + $exam * $poidsExam, 2);
                    $statut = match ($compteur++ % 7) {
                        0 => StatutNote::Brouillon,
                        1 => StatutNote::Soumis,
                        2 => StatutNote::Soumis,
                        3 => StatutNote::ValideFiliere,
                        4 => StatutNote::Rejete,
                        5 => StatutNote::EnCorrection,
                        default => StatutNote::Verrouille,
                    };

                    $note = new Note([
                        'etudiant_id' => $inscription->etudiant_id,
                        'module_id' => $module->id,
                        'session_examen_id' => $session->id,
                        'note_cc' => $cc,
                        'note_exam' => $exam,
                        'moyenne' => $moyenne,
                        'statut' => $statut,
                    ]);

                    if ($statut !== StatutNote::Brouillon) {
                        $note->submitted_by = $soumetteurId;
                        $note->submitted_at = now()->subDays(5);
                    }
                    if (in_array($statut, [StatutNote::ValideFiliere, StatutNote::Verrouille], true)) {
                        $note->validated_by = $adminId;
                        $note->validated_at = now()->subDays(3);
                    }
                    if ($statut === StatutNote::Verrouille) {
                        $note->locked_by = $adminId;
                        $note->locked_at = now()->subDays(1);
                    }
                    if ($statut === StatutNote::Rejete) {
                        $note->raison_rejet = 'Incohérence détectée entre la copie et la note saisie.';
                    }

                    $note->save();
                }
            }
        }
    }
}
