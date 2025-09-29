<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // User management
            'view-users',
            'create-users',
            'edit-users',
            'delete-users',
            'manage-users',

            // Client management
            'view-clients',
            'create-clients',
            'edit-clients',
            'delete-clients',
            'manage-clients',

            // Invoice management
            'view-invoices',
            'create-invoices',
            'edit-invoices',
            'delete-invoices',
            'manage-invoices',
            'change-invoice-status',
            'view-invoice-statistics',

            // Dashboard and reports
            'view-dashboard',
            'view-reports',
            'view-statistics',

            // System management
            'manage-system',
            'view-logs',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions

        // Super Admin - has all permissions
        $superAdmin = Role::create(['name' => 'super-admin']);
        $superAdmin->givePermissionTo(Permission::all());

        // Admin - has most permissions except super admin stuff
        $admin = Role::create(['name' => 'admin']);
        $admin->givePermissionTo([
            'view-users', 'create-users', 'edit-users', 'manage-users',
            'view-clients', 'create-clients', 'edit-clients', 'delete-clients', 'manage-clients',
            'view-invoices', 'create-invoices', 'edit-invoices', 'delete-invoices', 'manage-invoices',
            'change-invoice-status', 'view-invoice-statistics',
            'view-dashboard', 'view-reports', 'view-statistics',
        ]);

        // Manager - can manage clients and invoices
        $manager = Role::create(['name' => 'manager']);
        $manager->givePermissionTo([
            'view-clients', 'create-clients', 'edit-clients', 'manage-clients',
            'view-invoices', 'create-invoices', 'edit-invoices', 'manage-invoices',
            'change-invoice-status', 'view-invoice-statistics',
            'view-dashboard', 'view-reports', 'view-statistics',
        ]);

        // User - basic permissions
        $user = Role::create(['name' => 'user']);
        $user->givePermissionTo([
            'view-clients', 'create-clients', 'edit-clients',
            'view-invoices', 'create-invoices', 'edit-invoices',
            'view-dashboard', 'view-statistics',
        ]);

        // Assign roles to existing users based on their role field
        $users = User::all();
        foreach ($users as $user) {
            if ($user->role === 'admin') {
                $user->assignRole('admin');
            } else {
                $user->assignRole('user');
            }
        }
    }
}
