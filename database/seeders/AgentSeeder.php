<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Agent;

class AgentSeeder extends Seeder
{
    public function run(): void
    {
        $agents = [
            ['nom' => 'Konaté',    'prenom' => 'Oumarou',  'service_direction' => 'Direction Générale'],
            ['nom' => 'Diallo',    'prenom' => 'Ibrahim',  'service_direction' => 'Direction des Systèmes d\'Info.'],
            ['nom' => 'Traoré',    'prenom' => 'Issouf',   'service_direction' => 'Service Réseau'],
            ['nom' => 'Ouédraogo', 'prenom' => 'Mariam',   'service_direction' => 'Service Comptabilité'],
            ['nom' => 'Sawadogo',  'prenom' => 'Adama',    'service_direction' => 'Service Logistique'],
        ];

        foreach ($agents as $agent) {
            Agent::firstOrCreate(
                ['nom' => $agent['nom'], 'prenom' => $agent['prenom']],
                $agent
            );
        }
    }
}