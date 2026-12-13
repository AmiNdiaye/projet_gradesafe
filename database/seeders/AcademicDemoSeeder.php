<?php

namespace Database\Seeders;

use App\Enums\Role as RoleEnum;
use App\Enums\TypeSession;
use App\Models\AnneeAcademique;
use App\Models\Departement;
use App\Models\Filiere;
use App\Models\Module;
use App\Models\Niveau;
use App\Models\Promotion;
use App\Models\Semestre;
use App\Models\SessionExamen;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AcademicDemoSeeder extends Seeder
{
    public function run(): void
    {
        $annee = AnneeAcademique::updateOrCreate(
            ['libelle' => '2026-2027'],
            [
                'date_debut' => '2026-10-01',
                'date_fin' => '2027-07-31',
                'est_active' => true,
            ],
        );

        $niveauxData = [
            ['code' => 'L1', 'libelle' => 'Licence 1', 'ordre' => 1],
            ['code' => 'L2', 'libelle' => 'Licence 2', 'ordre' => 2],
            ['code' => 'L3', 'libelle' => 'Licence 3', 'ordre' => 3],
            ['code' => 'M1', 'libelle' => 'Master 1', 'ordre' => 4],
            ['code' => 'M2', 'libelle' => 'Master 2', 'ordre' => 5],
        ];
        $niveaux = [];
        foreach ($niveauxData as $data) {
            $niveaux[$data['code']] = Niveau::updateOrCreate(['code' => $data['code']], $data);
        }

        // Semestres : 2 par niveau (S1-S2 pour L1, S3-S4 pour L2, …)
        $semestreCounter = 1;
        foreach ($niveaux as $niveau) {
            for ($ordre = 1; $ordre <= 2; $ordre++) {
                Semestre::updateOrCreate(
                    ['code' => 'S'.$semestreCounter, 'niveau_id' => $niveau->id],
                    ['ordre' => $ordre],
                );
                $semestreCounter++;
            }
        }

        $deptSI = Departement::updateOrCreate(
            ['code' => 'SI'],
            ['nom' => 'Sciences Informatiques'],
        );
        $deptSM = Departement::updateOrCreate(
            ['code' => 'SM'],
            ['nom' => 'Sciences Mathématiques'],
        );

        // Enseignants de démo
        $benali = User::firstOrCreate(
            ['email' => 'benali@gradesafe.local'],
            [
                'name' => 'Pr. Benali',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'actif' => true,
            ],
        );
        if (! $benali->hasRole(RoleEnum::Enseignant->value)) {
            $benali->assignRole(RoleEnum::Enseignant->value);
        }

        $mansouri = User::firstOrCreate(
            ['email' => 'mansouri@gradesafe.local'],
            [
                'name' => 'Pr. Mansouri',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'actif' => true,
            ],
        );
        if (! $mansouri->hasRole(RoleEnum::Enseignant->value)) {
            $mansouri->assignRole(RoleEnum::Enseignant->value);
        }

        $filGI = Filiere::updateOrCreate(
            ['code' => 'GI'],
            [
                'nom' => 'Génie Informatique',
                'departement_id' => $deptSI->id,
            ],
        );
        $filGL = Filiere::updateOrCreate(
            ['code' => 'GL'],
            [
                'nom' => 'Génie Logiciel',
                'departement_id' => $deptSI->id,
            ],
        );
        $filMA = Filiere::updateOrCreate(
            ['code' => 'MA'],
            [
                'nom' => 'Mathématiques Appliquées',
                'departement_id' => $deptSM->id,
            ],
        );

        // Promotions (filière × niveau × année)
        foreach ([$filGI, $filGL, $filMA] as $filiere) {
            foreach (['L1', 'L2', 'L3'] as $code) {
                Promotion::updateOrCreate(
                    [
                        'filiere_id' => $filiere->id,
                        'niveau_id' => $niveaux[$code]->id,
                        'annee_academique_id' => $annee->id,
                    ],
                    [],
                );
            }
        }

        // Modules de démo
        $s1 = Semestre::where('code', 'S1')->first();
        $s2 = Semestre::where('code', 'S2')->first();
        $s3 = Semestre::where('code', 'S3')->first();

        $modulesData = [
            ['code' => 'INF-101', 'intitule' => 'Algorithmique I', 'filiere' => $filGI, 'semestre' => $s1, 'resp' => $benali, 'coef' => 3, 'ects' => 4],
            ['code' => 'INF-102', 'intitule' => 'Introduction à la programmation', 'filiere' => $filGI, 'semestre' => $s1, 'resp' => $benali, 'coef' => 3, 'ects' => 4],
            ['code' => 'INF-103', 'intitule' => 'Mathématiques discrètes', 'filiere' => $filGI, 'semestre' => $s1, 'resp' => $mansouri, 'coef' => 2, 'ects' => 3],
            ['code' => 'INF-201', 'intitule' => 'Structures de données', 'filiere' => $filGI, 'semestre' => $s2, 'resp' => $benali, 'coef' => 3, 'ects' => 4],
            ['code' => 'INF-204', 'intitule' => 'Bases de Données', 'filiere' => $filGL, 'semestre' => $s3, 'resp' => $mansouri, 'coef' => 4, 'ects' => 5],
            ['code' => 'INF-205', 'intitule' => 'Génie Logiciel', 'filiere' => $filGL, 'semestre' => $s3, 'resp' => $benali, 'coef' => 3, 'ects' => 4],
            ['code' => 'MAT-101', 'intitule' => 'Analyse I', 'filiere' => $filMA, 'semestre' => $s1, 'resp' => $mansouri, 'coef' => 4, 'ects' => 6],
            ['code' => 'MAT-102', 'intitule' => 'Algèbre linéaire', 'filiere' => $filMA, 'semestre' => $s1, 'resp' => $mansouri, 'coef' => 3, 'ects' => 4],
            ['code' => 'MAT-201', 'intitule' => 'Probabilités', 'filiere' => $filMA, 'semestre' => $s2, 'resp' => $mansouri, 'coef' => 3, 'ects' => 4],
            ['code' => 'MAT-202', 'intitule' => 'Statistiques', 'filiere' => $filMA, 'semestre' => $s2, 'resp' => $mansouri, 'coef' => 3, 'ects' => 4],
        ];

        foreach ($modulesData as $m) {
            Module::updateOrCreate(
                ['code' => $m['code']],
                [
                    'intitule' => $m['intitule'],
                    'filiere_id' => $m['filiere']->id,
                    'semestre_id' => $m['semestre']->id,
                    'coefficient' => $m['coef'],
                    'credits_ects' => $m['ects'],
                    'poids_cc' => 0.40,
                    'poids_exam' => 0.60,
                    'responsable_id' => $m['resp']->id,
                    'actif' => true,
                ],
            );
        }

        // Sessions d'examen Normale pour chaque promotion/semestre couvert
        foreach (Promotion::all() as $promotion) {
            $semestresDuNiveau = Semestre::where('niveau_id', $promotion->niveau_id)->get();
            foreach ($semestresDuNiveau as $semestre) {
                SessionExamen::updateOrCreate(
                    [
                        'promotion_id' => $promotion->id,
                        'semestre_id' => $semestre->id,
                        'type' => TypeSession::Normale->value,
                    ],
                    [],
                );
            }
        }
    }
}
