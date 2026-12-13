<?php

namespace Database\Factories;

use App\Enums\StatutInscription;
use App\Models\Etudiant;
use App\Models\Inscription;
use App\Models\Promotion;
use Illuminate\Database\Eloquent\Factories\Factory;

class InscriptionFactory extends Factory
{
    protected $model = Inscription::class;

    public function definition(): array
    {
        return [
            'etudiant_id' => Etudiant::factory(),
            'promotion_id' => Promotion::factory(),
            'groupe' => $this->faker->randomElement(['A', 'B']),
            'statut' => StatutInscription::Inscrit->value,
        ];
    }
}
