<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategorieSeeder::class,
            AgentSeeder::class,
            MagasinSeeder::class,
            MaterielSeeder::class,
            UserSeeder::class,
        ]);

        $this->call([
    CategorieSeeder::class,
    FournisseurSeeder::class,
    AgentSeeder::class,
    MagasinSeeder::class,
    MaterielSeeder::class,
    UserSeeder::class,
    RolePermissionSeeder::class, // ← ajoute ici
        ]);
    }
}