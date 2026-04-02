<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Facility;
use App\Models\Setting;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Facilities
        $facilities = [
            ['name' => 'WiFi', 'icon' => 'wifi', 'category' => 'room'],
            ['name' => 'AC', 'icon' => 'ac_unit', 'category' => 'room'],
            ['name' => 'Kamar Mandi Dalam', 'icon' => 'bathroom', 'category' => 'room'],
            ['name' => 'Kasur', 'icon' => 'bed', 'category' => 'room'],
            ['name' => 'Lemari', 'icon' => 'kitchen', 'category' => 'room'],
            ['name' => 'Meja Belajar', 'icon' => 'desk', 'category' => 'room'],
            ['name' => 'Dapur Bersama', 'icon' => 'restaurant', 'category' => 'common'],
            ['name' => 'Parkir Motor', 'icon' => 'two_wheeler', 'category' => 'common'],
            ['name' => 'Parkir Mobil', 'icon' => 'directions_car', 'category' => 'common'],
            ['name' => 'CCTV', 'icon' => 'videocam', 'category' => 'security'],
            ['name' => 'Penjaga Kost', 'icon' => 'security', 'category' => 'security'],
            ['name' => 'Ruang Cuci', 'icon' => 'local_laundry_service', 'category' => 'common'],
            ['name' => 'Akses 24 Jam', 'icon' => 'schedule', 'category' => 'common'],
        ];

        foreach ($facilities as $facility) {
            Facility::firstOrCreate(['name' => $facility['name']], $facility);
        }

        // 2. Seed Settings
        $settings = [
            [
                'key' => 'app_name',
                'group' => 'general',
                'label' => 'Application Name',
                'value' => 'Kostify Premium',
                'type' => 'text'
            ],
            [
                'key' => 'points_conversion_rate',
                'group' => 'points',
                'label' => 'Points Conversion Rate (1 point = X IDR)',
                'value' => 10000,
                'type' => 'number' // Every 10.000 spent = 1 point
            ],
            [
                'key' => 'points_expiry_days',
                'group' => 'points',
                'label' => 'Points Expiry (Days)',
                'value' => 365,
                'type' => 'number'
            ],
            [
                'key' => 'max_points_discount_percent',
                'group' => 'points',
                'label' => 'Max Discount Using Points (%)',
                'value' => 50,
                'type' => 'number'
            ]
        ];

        foreach ($settings as $setting) {
            Setting::firstOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
