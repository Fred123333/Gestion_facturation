<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Administrateur',
                'slug' => Role::ADMIN,
                'description' => "Gère les utilisateurs et supervise l'ensemble de l'activité.",
            ],
            [
                'name' => 'Comptable',
                'slug' => Role::ACCOUNTANT,
                'description' => 'Gère les clients, les produits, les factures et les paiements.',
            ],
            [
                'name' => 'Client',
                'slug' => Role::CLIENT,
                'description' => 'Consulte et télécharge ses propres factures.',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['slug' => $role['slug']], $role);
        }
    }
}
