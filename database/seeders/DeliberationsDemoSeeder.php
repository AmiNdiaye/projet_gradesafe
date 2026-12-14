<?php

namespace Database\Seeders;

use App\Models\Deliberation;
use App\Models\Inscription;
use App\Models\Module;
use App\Models\Promotion;
use App\Models\Semestre;
use App\Models\User;
use App\Services\Grading\GradingService;
use Illuminate\Database\Seeder;

class DeliberationsDemoSeeder extends Seeder
{
    public function run(): void
    {
        $service = app(GradingService::class);
        $admin = User::where('email', 'admin@gradesafe.local')->first();

        $promotions = Promotion::with('filiere')->get();

        foreach ($promotions as $promotion) {
            $semestres = Semestre::whereHas('modules', fn ($q) => $q->where('filiere_id', $promotion->filiere_id))->get();

            foreach ($semestres as $semestre) {
                $modules = Module::where('filiere_id', $promotion->filiere_id)
                    ->where('semestre_id', $semestre->id)
                    ->get();

                if ($modules->isEmpty()) {
                    continue;
                }

                $inscriptions = Inscription::where('promotion_id', $promotion->id)->with('etudiant')->get();

                foreach ($inscriptions as $inscription) {
                    $result = $service->decision($inscription->etudiant, $semestre, $modules);
                    if ($result['decision'] === null) {
                        continue;
                    }

                    Deliberation::updateOrCreate(
                        [
                            'etudiant_id' => $inscription->etudiant_id,
                            'semestre_id' => $semestre->id,
                            'annee_academique_id' => $promotion->annee_academique_id,
                        ],
                        [
                            'promotion_id' => $promotion->id,
                            'moyenne' => $result['moyenne'],
                            'mention' => $result['mention']?->value,
                            'decision' => $result['decision']->value,
                            'commentaire' => $result['raison'],
                            'delibere_par' => $admin?->id,
                            'delibere_le' => now()->subDays(2),
                        ]
                    );
                }
            }
        }
    }
}
