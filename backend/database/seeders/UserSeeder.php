<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Super Admin
        $superAdmin = User::updateOrCreate(
            ['email' => 'superadmin@kostin.com'],
            [
                'name' => 'KOSTIN Super Admin',
                'password' => Hash::make('SuperAdmin123!'),
                'phone' => '+6281234567890',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );
        $superAdmin->assignRole('super_admin');

        // 2. Admin Regional
        $regions = ['Jakarta', 'Surabaya', 'Bandung', 'Medan', 'Makassar'];
        foreach ($regions as $region) {
            $admin = User::updateOrCreate(
                ['email' => 'admin.' . strtolower($region) . '@kostin.com'],
                [
                    'name' => 'Admin ' . $region,
                    'password' => Hash::make('Admin123!'),
                    'phone' => '+62812' . rand(10000000, 99999999),
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]
            );
            $admin->assignRole('admin');
        }

        // 3. User Demo (Pencari Kost)
        $demo = User::updateOrCreate(
            ['email' => 'demo@kostin.com'],
            [
                'name' => 'Demo Pencari',
                'password' => Hash::make('Demo123!'),
                'phone' => '+628555' . rand(1000000, 9999999),
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );
        $demo->assignRole('tenant');

        // 4. Generate 125 Pemilik Kost (untuk KostSeeder)
        User::factory(125)->create(['status' => 'active'])->each(function ($user) {
            $user->assignRole('owner');
        });

        // 5. Generate 350 Pencari Kost (untuk Booking/Review)
        User::factory(350)->create(['status' => 'active'])->each(function ($user) {
            $user->assignRole('tenant');
        });
    }
}
