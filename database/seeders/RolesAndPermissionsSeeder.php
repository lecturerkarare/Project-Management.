<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define default roles and their permissions
        $roles = [
            'SYSADMIN' => ['view users', 'edit users', 'view roles', 'edit roles', 'manage projects'],
            'PROJECT MANAGER' => ['manage projects'],
            'USER' => ['view projects'],
        ];

        foreach ($roles as $roleName => $permissions) {
            
            $role = Role::firstOrCreate(
                ['name' => $roleName, 'guard_name' => 'web'],
                ['guard_name' => 'web']
            );

            // Create and assign permissions to the role
            foreach ($permissions as $permissionName) {
                $permission = Permission::firstOrCreate(
                    ['name' => $permissionName, 'guard_name' => 'web'],
                    ['guard_name' => 'web']
                );
                $role->givePermissionTo($permission);
            }
        }
    }
}