<?php

namespace Database\Seeders;

use App\Enums\StatutNote;
use App\Models\Inscription;
use App\Models\Module;
use App\Models\Note;
use App\Models\SessionExamen;
use App\Models\User;
use Illuminate\Database\Seeder;

class NotesDemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@gradesafe.local')->first();
        $uid = $admin?->id;

        $modules = Module::with('filiere')->get()->keyBy('id');
        $sessions = SessionExamen::with('promotion')->get();

        $compteur = 0;
        foreach ($sessions as $session) {
            $inscriptions = Inscription::where('promotion_id', $session->promotion_id)->with('etudiant')->get();
            if ($inscriptions->isEmpty()) {
                continue;
            }

            $sessionModules = $modules->where('filiere_id', $session->promotion?->filiere_id)
                ->where('semestre_id', $session->semestre_id);

            foreach ($sessionModules as $module) {
                foreach ($inscriptions as $inscription) {
                    $cc = round(mt_rand(400, 1900) / 100, 2);
                    $exam = round(mt_rand(400, 1900) / 100, 2);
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
                        'statut' => $statut,
                    ]);

                    if ($statut !== StatutNote::Brouillon) {
                        $note->submitted_by = $uid;
                        $note->submitted_at = now()->subDays(5);
                    }
                    if (in_array($statut, [StatutNote::ValideFiliere, StatutNote::Verrouille], true)) {
                        $note->validated_by = $uid;
                        $note->validated_at = now()->subDays(3);
                    }
                    if ($statut === StatutNote::Verrouille) {
                        $note->locked_by = $uid;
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
