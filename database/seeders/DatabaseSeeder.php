<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            AdminUserSeeder::class,
            AcademicDemoSeeder::class,
            StudentsDemoSeeder::class,
            NotesDemoSeeder::class,
            DeliberationsDemoSeeder::class,
            DemoUsersSeeder::class,
        ]);
    }
}
