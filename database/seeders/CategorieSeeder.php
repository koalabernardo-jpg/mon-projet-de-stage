<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categorie;

class CategorieSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nom' => 'Informatique',  'description' => 'Ordinateurs, laptops, tablettes'],
            ['nom' => 'Impression',    'description' => 'Imprimantes, scanners, copieurs'],
            ['nom' => 'Réseau',        'description' => 'Switches, routeurs, câbles réseau'],
            ['nom' => 'Périphérique',  'description' => 'Écrans, claviers, souris'],
            ['nom' => 'Accessoire',    'description' => 'Clés USB, câbles, adaptateurs'],
            ['nom' => 'Mobilier',      'description' => 'Bureaux, chaises, armoires'],
            ['nom' => 'Téléphonie',    'description' => 'Téléphones fixes et mobiles'],
        ];

        foreach ($categories as $cat) {
            Categorie::firstOrCreate(['nom' => $cat['nom']], $cat);
        }
    }
}