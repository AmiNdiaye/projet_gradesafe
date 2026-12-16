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

        // Jusqu'à 3 comptes étudiants liés aux étudiants qui ont le plus de notes
        // verrouillées, pour pouvoir démontrer en soutenance que chaque étudiant
        // voit uniquement les siennes depuis le portail "Mes notes".
        $classement = Note::where('statut', StatutNote::Verrouille->value)
            ->selectRaw('etudiant_id, count(*) as n')
            ->groupBy('etudiant_id')
            ->orderByDesc('n')
            ->limit(3)
            ->pluck('etudiant_id');

        if ($classement->isEmpty()) {
            $classement = Etudiant::orderBy('matricule')->limit(3)->pluck('id');
        }

        $emails = ['etudiant@gradesafe.local', 'etudiant2@gradesafe.local', 'etudiant3@gradesafe.local'];

        foreach ($classement as $i => $etudiantId) {
            if (! isset($emails[$i])) {
                break;
            }
            $etudiant = Etudiant::find($etudiantId);
            if (! $etudiant) {
                continue;
            }

            $user = User::updateOrCreate(
                ['email' => $emails[$i]],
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

            // Détacher un éventuel ancien lien du compte vers un autre étudiant.
            Etudiant::where('user_id', $user->id)
                ->where('id', '!=', $etudiant->id)
                ->update(['user_id' => null]);

            if ($etudiant->user_id !== $user->id) {
                $etudiant->user_id = $user->id;
                $etudiant->save();
            }
        }
    }
}
