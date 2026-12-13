<?php

namespace Database\Factories;

use App\Models\Departement;
use App\Models\Filiere;
use Illuminate\Database\Eloquent\Factories\Factory;

class FiliereFactory extends Factory
{
    protected $model = Filiere::class;

    public function definition(): array
    {
        return [
            'code' => strtoupper($this->faker->unique()->lexify('????')),
            'nom' => 'Filière '.$this->faker->words(2, true),
            'departement_id' => Departement::factory(),
            'chef_id' => null,
        ];
    }
}
