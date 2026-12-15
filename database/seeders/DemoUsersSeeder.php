<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Enums\StatutNote;
use App\Models\Etudiant;
use App\Models\Note;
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

        // Compte étudiant lié à un étudiant qui a réellement des notes verrouillées,
        // pour que le portail "Mes notes" affiche quelque chose d'utile en démo.
        // Fallback sur le premier étudiant s'il n'y a pas encore de notes verrouillées.
        $etudiantId = Note::where('statut', StatutNote::Verrouille->value)
            ->selectRaw('etudiant_id, count(*) as n')
            ->groupBy('etudiant_id')
            ->orderByDesc('n')
            ->value('etudiant_id');

        $etudiant = $etudiantId
            ? Etudiant::find($etudiantId)
            : Etudiant::orderBy('matricule')->first();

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
