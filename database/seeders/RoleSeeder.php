<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Administrador',
                'slug' => 'admin',
                'description' => 'Acceso completo al sistema',
            ],
            [
                'name' => 'Vendedor',
                'slug' => 'seller',
                'description' => 'Propietario de una tienda',
            ],
            [
                'name' => 'Comprador',
                'slug' => 'buyer',
                'description' => 'Usuario comprador habitual',
            ],
            [
                'name' => 'Colaborador',
                'slug' => 'collaborator',
                'description' => 'Usuario con permisos limitados en una tienda',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['slug' => $role['slug']], $role);
        }
    }
}
