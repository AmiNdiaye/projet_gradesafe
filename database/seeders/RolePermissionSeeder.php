<?php

namespace Database\Seeders;

use App\Enums\Permission as P;
use App\Enums\Role as R;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (P::values() as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $roles = [];
        foreach (R::values() as $role) {
            $roles[$role] = Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        // Matrice tirée de CLAUDE.md + docs/analyse.md
        $matrix = [
            R::Admin->value => P::values(),

            R::ChefDepartement->value => [
                P::FilieresManage->value,
                P::ModulesManage->value,
                P::DepartementsManage->value,
            ],

            R::ChefFiliere->value => [
                P::NotesValidateFiliere->value,
                P::NotesReject->value,
                P::NotesLock->value,
                P::JurysStart->value,
            ],

            R::Scolarite->value => [
                P::EtudiantsManage->value,
                P::NotesImportCsv->value,
                P::NotesScan->value,
                P::NotesCorrectOcr->value,
                P::NotesReject->value,
                P::JurysStart->value,
                P::ExportsBulletins->value,
                P::ExportsRawData->value,
            ],

            R::Enseignant->value => [
                P::NotesScan->value,
                P::NotesCorrectOcr->value,
                P::NotesSubmit->value,
            ],

            R::Etudiant->value => [
                P::NotesViewOwn->value,
                P::BulletinsDownloadOwn->value,
            ],
        ];

        foreach ($matrix as $roleName => $permissions) {
            $roles[$roleName]->syncPermissions($permissions);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
