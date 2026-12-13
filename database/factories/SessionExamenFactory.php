<?php

namespace Database\Factories;

use App\Enums\TypeSession;
use App\Models\Promotion;
use App\Models\Semestre;
use App\Models\SessionExamen;
use Illuminate\Database\Eloquent\Factories\Factory;

class SessionExamenFactory extends Factory
{
    protected $model = SessionExamen::class;

    public function definition(): array
    {
        return [
            'promotion_id' => Promotion::factory(),
            'semestre_id' => Semestre::factory(),
            'type' => TypeSession::Normale->value,
            'date_debut' => null,
            'date_fin' => null,
        ];
    }

    public function rattrapage(): static
    {
        return $this->state(['type' => TypeSession::Rattrapage->value]);
    }
}
