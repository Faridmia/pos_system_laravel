<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        $permissions = [
            'manage_users',
            'manage_roles',
            'manage_products',
            'manage_sales',
            'manage_purchases',
            'manage_expenses',
            'view_dashboard',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create Roles and assign existing permissions
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin']);

        $managerRole = Role::firstOrCreate(['name' => 'Manager']);
        $managerRole->givePermissionTo([
            'view_dashboard',
            'manage_products',
            'manage_sales',
            'manage_purchases',
            'manage_expenses'
        ]);

        $cashierRole = Role::firstOrCreate(['name' => 'Cashier']);
        $cashierRole->givePermissionTo([
            'view_dashboard',
            'manage_sales'
        ]);

        // Assign Super Admin to existing admin user
        $admin = \App\Models\User::where('email', 'admin@gmail.com')->first();
        if ($admin) {
            $admin->assignRole($superAdminRole);
        }
    }
}
