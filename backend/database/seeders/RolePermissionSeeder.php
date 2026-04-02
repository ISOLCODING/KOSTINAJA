<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        $permissions = [
            'view-dashboard',
            'manage-users',
            'manage-roles',
            'manage-kosts',
            'manage-own-kosts',
            'manage-bookings',
            'view-reports',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        // Create Roles and Assign Permissions
        
        // Super Admin
        $superAdminRole = Role::findOrCreate('super_admin');
        $superAdminRole->givePermissionTo(Permission::all());

        // Admin
        $adminRole = Role::findOrCreate('admin');
        $adminRole->givePermissionTo(['view-dashboard', 'manage-kosts', 'manage-bookings']);

        // Owner
        $ownerRole = Role::findOrCreate('owner');
        $ownerRole->givePermissionTo(['view-dashboard', 'manage-own-kosts', 'manage-bookings']);

        // Tenant
        $tenantRole = Role::findOrCreate('tenant');
        $tenantRole->givePermissionTo(['view-dashboard']);

        // Create initial Super Admin User
        $adminEmail = 'admin@kostku.com';
        $user = User::where('email', $adminEmail)->first();

        if (!$user) {
            $user = User::create([
                'name' => 'Super Admin',
                'email' => $adminEmail,
                'phone' => '081234567890',
                'password' => Hash::make('password'),
                'status' => 'active',
            ]);
        }

        $user->assignRole($superAdminRole);
        
        echo "Roles and Super Admin user seeded successfully!\n";
    }
}
