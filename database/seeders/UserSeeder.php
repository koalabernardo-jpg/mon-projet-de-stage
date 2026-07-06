<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Agent;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Compte Admin
        User::firstOrCreate(
            ['email' => 'admin@anptic.bf'],
            [
                'name'     => 'Administrateur SIGSAR',
                'password' => Hash::make('admin1234'),
                'role'     => 'admin',
            ]
        );
        
        // Compte Magasinier
        User::firstOrCreate(
            ['email' => 'magasinier@anptic.bf'],
            [
                'name'     => 'Diallo Ibrahim',
                'password' => Hash::make('magasinier1234'),
                'role'     => 'magasinier',
            ]
        );

        // Compte Agent
        $agent = Agent::where('nom', 'Traoré')->first();
        User::firstOrCreate(
            ['email' => 'agent@anptic.bf'],
            [
                'name'     => 'Traoré Issouf',
                'password' => Hash::make('agent1234'),
                'role'     => 'agent',
                'agent_id' => $agent?->id,
            ]
        );
    }
}