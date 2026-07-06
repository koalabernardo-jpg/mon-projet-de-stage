<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Permissions par module
        $permissions = [
            // Stocks
            ['nom' => 'stocks.voir',      'description' => 'Consulter les stocks',         'module' => 'Stocks'],
            ['nom' => 'stocks.creer',     'description' => 'Créer un stock',               'module' => 'Stocks'],
            ['nom' => 'stocks.modifier',  'description' => 'Modifier un stock',            'module' => 'Stocks'],
            ['nom' => 'stocks.supprimer', 'description' => 'Supprimer un stock',           'module' => 'Stocks'],
            // Matériels
            ['nom' => 'materiels.voir',      'description' => 'Consulter les matériels',   'module' => 'Matériels'],
            ['nom' => 'materiels.creer',     'description' => 'Créer un matériel',         'module' => 'Matériels'],
            ['nom' => 'materiels.modifier',  'description' => 'Modifier un matériel',      'module' => 'Matériels'],
            ['nom' => 'materiels.supprimer', 'description' => 'Supprimer un matériel',     'module' => 'Matériels'],
            // Mouvements
            ['nom' => 'mouvements.voir',   'description' => 'Voir les mouvements',         'module' => 'Mouvements'],
            ['nom' => 'mouvements.creer',  'description' => 'Enregistrer un mouvement',    'module' => 'Mouvements'],
            // Affectations
            ['nom' => 'affectations.voir',      'description' => 'Voir les affectations',  'module' => 'Affectations'],
            ['nom' => 'affectations.creer',     'description' => 'Créer une affectation',  'module' => 'Affectations'],
            ['nom' => 'affectations.modifier',  'description' => 'Modifier affectation',   'module' => 'Affectations'],
            ['nom' => 'affectations.supprimer', 'description' => 'Supprimer affectation',  'module' => 'Affectations'],
            // Rebuts
            ['nom' => 'rebuts.voir',     'description' => 'Voir les rebuts',               'module' => 'Rebuts'],
            ['nom' => 'rebuts.creer',    'description' => 'Déclarer un rebut',             'module' => 'Rebuts'],
            ['nom' => 'rebuts.valider',  'description' => 'Valider un rebut',              'module' => 'Rebuts'],
            // Agents
            ['nom' => 'agents.voir',      'description' => 'Voir les agents',              'module' => 'Agents'],
            ['nom' => 'agents.creer',     'description' => 'Créer un agent',               'module' => 'Agents'],
            ['nom' => 'agents.modifier',  'description' => 'Modifier un agent',            'module' => 'Agents'],
            ['nom' => 'agents.supprimer', 'description' => 'Supprimer un agent',           'module' => 'Agents'],
            // Utilisateurs
            ['nom' => 'users.voir',      'description' => 'Voir les utilisateurs',         'module' => 'Utilisateurs'],
            ['nom' => 'users.creer',     'description' => 'Créer un utilisateur',          'module' => 'Utilisateurs'],
            ['nom' => 'users.modifier',  'description' => 'Modifier un utilisateur',       'module' => 'Utilisateurs'],
            ['nom' => 'users.supprimer', 'description' => 'Supprimer un utilisateur',      'module' => 'Utilisateurs'],
            // Rapports
            ['nom' => 'rapports.voir',   'description' => 'Accéder aux rapports PDF',      'module' => 'Rapports'],
        ];

        foreach ($permissions as $p) {
            Permission::firstOrCreate(['nom' => $p['nom']], $p);
        }

        // Rôles avec leurs permissions
        $roles = [
            [
                'nom'         => 'DG',
                'description' => 'Directeur Général — accès total',
                'couleur'     => '#7c3aed',
                'permissions' => Permission::pluck('nom')->toArray(), // toutes
            ],
            [
                'nom'         => 'Administrateur',
                'description' => 'CPM — gestion opérationnelle complète',
                'couleur'     => '#0ea5e9',
                'permissions' => [
                    'stocks.voir','stocks.creer','stocks.modifier','stocks.supprimer',
                    'materiels.voir','materiels.creer','materiels.modifier','materiels.supprimer',
                    'mouvements.voir','mouvements.creer',
                    'affectations.voir','affectations.creer','affectations.modifier','affectations.supprimer',
                    'rebuts.voir','rebuts.creer','rebuts.valider',
                    'agents.voir','agents.creer','agents.modifier','agents.supprimer',
                    'users.voir','users.creer','users.modifier',
                    'rapports.voir',
                ],
            ],
            [
                'nom'         => 'Magasinier',
                'description' => 'Gestion quotidienne des stocks',
                'couleur'     => '#22c55e',
                'permissions' => [
                    'stocks.voir','stocks.creer','stocks.modifier',
                    'materiels.voir','materiels.creer','materiels.modifier',
                    'mouvements.voir','mouvements.creer',
                    'rebuts.voir','rebuts.creer',
                    'rapports.voir',
                ],
            ],
            [
                'nom'         => 'Agent',
                'description' => 'Consultation des affectations personnelles',
                'couleur'     => '#f59e0b',
                'permissions' => [
                    'affectations.voir',
                ],
            ],
        ];

        foreach ($roles as $r) {
            $role = Role::firstOrCreate(
                ['nom' => $r['nom']],
                ['description' => $r['description'], 'couleur' => $r['couleur']]
            );

            $permissionIds = Permission::whereIn('nom', $r['permissions'])->pluck('id');
            $role->permissions()->sync($permissionIds);
        }
    }
}