<?php

namespace Database\Seeders;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer les rôles
        $adminRole = Role::create(['name' => 'admin']);
        $userRole = Role::create(['name' => 'user']);

        // Créer des permissions (facultatif pour votre cas)
        Permission::create(['name' => 'access admin dashboard']);
        Permission::create(['name' => 'access user dashboard']);

        // Assigner des permissions aux rôles (facultatif)
        $adminRole->givePermissionTo('access admin dashboard');
        $userRole->givePermissionTo('access user dashboard');
    }
}
