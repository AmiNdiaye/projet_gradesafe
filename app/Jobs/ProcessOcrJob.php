<?php

namespace App\Jobs;

use App\Enums\StatutFeuille;
use App\Enums\StatutNote;
use App\Models\Etudiant;
use App\Models\FeuilleNotes;
use App\Models\Note;
use App\Services\Ocr\OcrFactory;
use App\Services\Ocr\OcrResultParser;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProcessOcrJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;
    public int $timeout = 180;

    public function __construct(public int $feuilleId) {}

    public function handle(OcrResultParser $parser): void
    {
        $feuille = FeuilleNotes::with('module')->find($this->feuilleId);
        if (! $feuille) {
            return;
        }

        $feuille->forceFill([
            'statut' => StatutFeuille::Processing->value,
            'ocr_demarre_a' => now(),
            'erreur' => null,
        ])->save();

        try {
            $absolu = Storage::disk('local')->path($feuille->fichier_path);
            if (! file_exists($absolu)) {
                throw new \RuntimeException("Fichier introuvable : {$feuille->fichier_path}");
            }

            $driver = OcrFactory::make();
            $resultat = $driver->run($absolu);

            $lignes = $parser->parse($resultat->texteBrut);
            $notesCreees = $this->creerNotesBrouillon($feuille, $lignes);

            $seuil = (int) config('ocr.confiance_min', 70);
            $statut = $resultat->confiance >= $seuil && $notesCreees > 0
                ? StatutFeuille::OcrDone
                : StatutFeuille::CorrectionNeeded;

            $feuille->forceFill([
                'statut' => $statut->value,
                'ocr_confiance' => $resultat->confiance,
                'ocr_texte_brut' => $resultat->texteBrut,
                'ocr_termine_a' => now(),
            ])->save();
        } catch (Throwable $e) {
            Log::error('OCR échoué', ['feuille' => $feuille->id, 'erreur' => $e->getMessage()]);
            $feuille->forceFill([
                'statut' => StatutFeuille::Error->value,
                'erreur' => $e->getMessage(),
                'ocr_termine_a' => now(),
            ])->save();
            throw $e;
        }
    }

    private function creerNotesBrouillon(FeuilleNotes $feuille, array $lignes): int
    {
        if (empty($lignes)) {
            return 0;
        }

        return DB::transaction(function () use ($feuille, $lignes) {
            $count = 0;
            $module = $feuille->module;

            foreach ($lignes as $ligne) {
                $etudiant = Etudiant::where('matricule', $ligne['matricule'])->first();
                if (! $etudiant) {
                    continue;
                }

                $note = Note::firstOrNew([
                    'etudiant_id' => $etudiant->id,
                    'module_id' => $feuille->module_id,
                    'session_examen_id' => $feuille->session_examen_id,
                ]);

                // Ne jamais écraser une note verrouillée
                if ($note->exists && $note->statut === StatutNote::Verrouille) {
                    continue;
                }

                $note->feuille_id = $feuille->id;
                $note->note_cc = $ligne['note_cc'];
                $note->note_exam = $ligne['note_exam'];
                $note->setRelation('module', $module);
                $note->recomputeMoyenne();
                $note->statut = StatutNote::Brouillon->value;
                $note->save();
                $count++;
            }

            return $count;
        });
    }
}
