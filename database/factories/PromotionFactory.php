<?php

namespace Database\Factories;

use App\Models\AnneeAcademique;
use App\Models\Filiere;
use App\Models\Niveau;
use App\Models\Promotion;
use Illuminate\Database\Eloquent\Factories\Factory;

class PromotionFactory extends Factory
{
    protected $model = Promotion::class;

    public function definition(): array
    {
        return [
            'filiere_id' => Filiere::factory(),
            'niveau_id' => Niveau::factory(),
            'annee_academique_id' => AnneeAcademique::factory(),
        ];
    }
}
