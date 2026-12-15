<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Etudiant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        $comptes = [
            [
                'email' => 'kone@gradesafe.local',
                'name' => 'Pr. Koné',
                'role' => Role::ChefDepartement->value,
            ],
            [
                'email' => 'diallo@gradesafe.local',
                'name' => 'Pr. Diallo',
                'role' => Role::ChefFiliere->value,
            ],
            [
                'email' => 'scolarite@gradesafe.local',
                'name' => 'Mme Fall',
                'role' => Role::Scolarite->value,
            ],
        ];

        foreach ($comptes as $c) {
            $user = User::updateOrCreate(
                ['email' => $c['email']],
                [
                    'name' => $c['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'actif' => true,
                ],
            );

            if (! $user->hasRole($c['role'])) {
                $user->syncRoles([$c['role']]);
            }
        }

        // Compte étudiant lié au premier étudiant seedé, pour tester le portail "Mes notes".
        $etudiant = Etudiant::orderBy('matricule')->first();
        if ($etudiant) {
            $user = User::updateOrCreate(
                ['email' => 'etudiant@gradesafe.local'],
                [
                    'name' => $etudiant->prenom.' '.$etudiant->nom,
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'actif' => true,
                ],
            );

            if (! $user->hasRole(Role::Etudiant->value)) {
                $user->syncRoles([Role::Etudiant->value]);
            }

            if ($etudiant->user_id !== $user->id) {
                $etudiant->user_id = $user->id;
                $etudiant->save();
            }
        }
    }
}
