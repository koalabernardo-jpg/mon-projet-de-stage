<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Materiel;

class MaterielSeeder extends Seeder
{
    public function run(): void
    {
        $materiels = [
            ['code_unique' => 'LT-0001', 'designation' => 'Laptop Dell Latitude',    'categorie' => 'Informatique', 'statut' => 'disponible'],
            ['code_unique' => 'LT-0002', 'designation' => 'Laptop HP ProBook',        'categorie' => 'Informatique', 'statut' => 'affecte'],
            ['code_unique' => 'IMP-0001','designation' => 'Imprimante HP LaserJet',   'categorie' => 'Impression',   'statut' => 'en_panne'],
            ['code_unique' => 'EC-0001', 'designation' => 'Écran Samsung 24"',        'categorie' => 'Périphérique', 'statut' => 'disponible'],
            ['code_unique' => 'USB-0001','designation' => 'Clé USB 16 Go',            'categorie' => 'Accessoire',   'statut' => 'disponible'],
            ['code_unique' => 'SW-0001', 'designation' => 'Switch Cisco 24 ports',    'categorie' => 'Réseau',       'statut' => 'disponible'],
            ['code_unique' => 'CAB-0001','designation' => 'Câble RJ-45 cat6 (lot 10)','categorie' => 'Réseau',       'statut' => 'disponible'],
        ];

        foreach ($materiels as $materiel) {
            Materiel::firstOrCreate(
                ['code_unique' => $materiel['code_unique']],
                $materiel
            );
        }
    }
}