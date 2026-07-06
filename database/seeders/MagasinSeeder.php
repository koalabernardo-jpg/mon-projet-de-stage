<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Magasin;

class MagasinSeeder extends Seeder
{
    public function run(): void
    {
        $magasins = [
            ['nom' => 'Magasin A', 'localisation' => 'Bâtiment Principal - RDC'],
            ['nom' => 'Magasin B', 'localisation' => 'Bâtiment Annexe - 1er étage'],
            ['nom' => 'Magasin C', 'localisation' => 'Bâtiment Technique - RDC'],
        ];

        foreach ($magasins as $magasin) {
            Magasin::firstOrCreate(['nom' => $magasin['nom']], $magasin);
        }
    }
}