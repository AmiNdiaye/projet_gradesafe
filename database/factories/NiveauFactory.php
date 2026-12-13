<?php

namespace Database\Factories;

use App\Models\Niveau;
use Illuminate\Database\Eloquent\Factories\Factory;

class NiveauFactory extends Factory
{
    protected $model = Niveau::class;

    public function definition(): array
    {
        return [
            'code' => strtoupper($this->faker->unique()->bothify('?#')),
            'libelle' => 'Niveau '.$this->faker->word(),
            'ordre' => $this->faker->numberBetween(1, 5),
        ];
    }
}
