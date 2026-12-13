<?php

namespace Database\Factories;

use App\Enums\Genre;
use App\Models\Etudiant;
use Illuminate\Database\Eloquent\Factories\Factory;

class EtudiantFactory extends Factory
{
    protected $model = Etudiant::class;

    public function definition(): array
    {
        $genre = $this->faker->randomElement([Genre::M->value, Genre::F->value]);
        $prenom = $genre === Genre::M->value
            ? $this->faker->firstNameMale()
            : $this->faker->firstNameFemale();
        $nom = $this->faker->lastName();

        return [
            'user_id' => null,
            'matricule' => 'ETU'.$this->faker->unique()->numerify('######'),
            'nom' => strtoupper($nom),
            'prenom' => $prenom,
            'date_naissance' => $this->faker->dateTimeBetween('-25 years', '-17 years')->format('Y-m-d'),
            'lieu_naissance' => $this->faker->city(),
            'genre' => $genre,
            'email' => $this->faker->unique()->safeEmail(),
            'telephone' => $this->faker->phoneNumber(),
        ];
    }
}
