<?php

namespace Database\Factories;

use App\Models\Filiere;
use App\Models\Module;
use App\Models\Semestre;
use Illuminate\Database\Eloquent\Factories\Factory;

class ModuleFactory extends Factory
{
    protected $model = Module::class;

    public function definition(): array
    {
        return [
            'code' => strtoupper($this->faker->unique()->bothify('??#-###')),
            'intitule' => $this->faker->words(3, true),
            'filiere_id' => Filiere::factory(),
            'semestre_id' => Semestre::factory(),
            'credits_ects' => $this->faker->numberBetween(2, 6),
            'coefficient' => $this->faker->numberBetween(1, 4),
            'poids_cc' => 0.40,
            'poids_exam' => 0.60,
            'note_eliminatoire' => null,
            'responsable_id' => null,
            'actif' => true,
        ];
    }
}
