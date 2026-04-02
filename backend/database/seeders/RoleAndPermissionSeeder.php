<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Create Permissions
        $permissions = [
            // Admin Panel
            'view admin panel',
            // User Management
            'view users', 'create users', 'edit users', 'delete users',
            // Kost Management
            'view kosts', 'create kosts', 'edit kosts', 'delete kosts', 'approve kosts', 'reject kosts',
            // Booking Management
            'view bookings', 'edit bookings', 'cancel bookings', 'approve bookings',
            // Review Management
            'view reviews', 'delete reviews', 'reply reviews',
            // Settings
            'manage settings',
            // Finance
            'view reports', 'manage points'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 2. Create Roles and assign created permissions

        // Role: Super Admin (all permissions)
        $superAdminRole = Role::firstOrCreate(['name' => 'super_admin']);
        $superAdminRole->givePermissionTo(Permission::all());

        // Role: Owner
        $ownerRole = Role::firstOrCreate(['name' => 'owner']);
        $ownerRole->givePermissionTo([
            'view admin panel',
            'view kosts', 'create kosts', 'edit kosts', 'delete kosts',
            'view bookings', 'approve bookings', 'cancel bookings',
            'view reviews', 'reply reviews',
            'view reports'
        ]);

        // Role: User (tenant)
        $userRole = Role::firstOrCreate(['name' => 'user']);
        // Usually tenants don't access Filament, they use the Next.js frontend

        // 3. Create Default Admin User
        $admin = User::firstOrCreate([
            'email' => 'admin@kostify.com'
        ], [
            'name' => 'Super Administrator',
            'password' => Hash::make('password'), // password
            'phone' => '080000000000',
            'email_verified_at' => now(),
            'status' => 'active',
            'remember_token' => Str::random(10),
        ]);
        $admin->assignRole($superAdminRole);

        // 4. Create dummy owner
        $owner = User::firstOrCreate([
            'email' => 'owner@kostify.com'
        ], [
            'name' => 'Kost Owner',
            'password' => Hash::make('password'),
            'phone' => '081111111111',
            'email_verified_at' => now(),
            'status' => 'active',
            'remember_token' => Str::random(10),
        ]);
        $owner->assignRole($ownerRole);
    }
}
