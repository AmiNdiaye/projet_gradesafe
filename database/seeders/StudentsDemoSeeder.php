<?php

namespace Database\Seeders;

use App\Enums\StatutInscription;
use App\Models\Etudiant;
use App\Models\Inscription;
use App\Models\Promotion;
use Illuminate\Database\Seeder;

class StudentsDemoSeeder extends Seeder
{
    public function run(): void
    {
        $promotions = Promotion::with('anneeAcademique')
            ->whereHas('anneeAcademique', fn ($q) => $q->where('est_active', true))
            ->get();

        if ($promotions->isEmpty()) {
            return;
        }

        // 20 étudiants répartis sur les promotions
        $etudiants = Etudiant::factory()->count(20)->create();
        $groupes = ['A', 'B'];

        foreach ($etudiants as $i => $etudiant) {
            $promotion = $promotions[$i % $promotions->count()];
            Inscription::firstOrCreate(
                [
                    'etudiant_id' => $etudiant->id,
                    'promotion_id' => $promotion->id,
                ],
                [
                    'groupe' => $groupes[$i % 2],
                    'statut' => StatutInscription::Inscrit->value,
                ],
            );
        }
    }
}
