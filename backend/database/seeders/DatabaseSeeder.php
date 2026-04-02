<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database in correct order.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class, // Roles: super_admin, admin, owner, tenant
            MasterDataSeeder::class,     // Settings & basic facilities
            FacilitySeeder::class,       // Detailed premium facilities
            UserSeeder::class,           // Demo accounts & users
            KostSeeder::class,           // The properties (needs owners & facilities)
            BookingSeeder::class,        // The transactions (needs kosts & tenants)
            ReviewSeeder::class,         // The social proof (needs completed bookings)
            FavoriteSeeder::class,       // User preferences
            ChatSeeder::class,           // Communication
            PointsSeeder::class,         // Rewards history
        ]);
    }
}
