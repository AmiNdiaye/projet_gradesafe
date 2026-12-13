<?php

namespace Database\Factories;

use App\Models\Niveau;
use App\Models\Semestre;
use Illuminate\Database\Eloquent\Factories\Factory;

class SemestreFactory extends Factory
{
    protected $model = Semestre::class;

    public function definition(): array
    {
        return [
            'code' => 'S'.$this->faker->numberBetween(1, 10),
            'niveau_id' => Niveau::factory(),
            'ordre' => $this->faker->numberBetween(1, 2),
        ];
    }
}
