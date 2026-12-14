<?php

namespace Database\Factories;

use App\Models\AnneeAcademique;
use Illuminate\Database\Eloquent\Factories\Factory;

class AnneeAcademiqueFactory extends Factory
{
    protected $model = AnneeAcademique::class;

    public function definition(): array
    {
        $start = $this->faker->unique()->numberBetween(2020, 2050);

        return [
            'libelle' => $start.'-'.($start + 1),
            'date_debut' => "$start-10-01",
            'date_fin' => ($start + 1).'-07-31',
            'est_active' => false,
        ];
    }

    public function active(): static
    {
        return $this->state(['est_active' => true]);
    }
}
