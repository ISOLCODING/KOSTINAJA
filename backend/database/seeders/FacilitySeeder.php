<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            // ROOM
            ['name' => 'AC', 'icon' => 'Snowflake', 'category' => 'room'],
            ['name' => 'WiFi', 'icon' => 'Wifi', 'category' => 'room'],
            ['name' => 'Kamar Mandi Dalam', 'icon' => 'Bath', 'category' => 'room'],
            ['name' => 'Kasur', 'icon' => 'Bed', 'category' => 'room'],
            ['name' => 'Lemari', 'icon' => 'Cabinet', 'category' => 'room'],
            ['name' => 'Meja Belajar', 'icon' => 'School', 'category' => 'room'],
            ['name' => 'TV', 'icon' => 'Tv', 'category' => 'room'],
            ['name' => 'Karpet', 'icon' => 'Carpet', 'category' => 'room'],

            // COMMON
            ['name' => 'Dapur Umum', 'icon' => 'CookingPot', 'category' => 'common'],
            ['name' => 'Ruang Tamu', 'icon' => 'Sofa', 'category' => 'common'],
            ['name' => 'Ruang Makan', 'icon' => 'Utensils', 'category' => 'common'],
            ['name' => 'Area Jemur', 'icon' => 'Sun', 'category' => 'common'],
            ['name' => 'Musholla', 'icon' => 'Church', 'category' => 'common'],
            ['name' => 'Taman', 'icon' => 'Flower2', 'category' => 'common'],
            ['name' => 'Rooftop', 'icon' => 'Building2', 'category' => 'common'],
            ['name' => 'Kolam Renang', 'icon' => 'Waves', 'category' => 'common'],
            ['name' => 'Gym', 'icon' => 'Dumbbell', 'category' => 'common'],
            ['name' => 'Laundry', 'icon' => 'Shirt', 'category' => 'common'],

            // SECURITY
            ['name' => 'CCTV', 'icon' => 'Camera', 'category' => 'security'],
            ['name' => 'Security 24 Jam', 'icon' => 'Shield', 'category' => 'security'],
            ['name' => 'Akses Kartu', 'icon' => 'CreditCard', 'category' => 'security'],
            ['name' => 'Pagar Elektrik', 'icon' => 'Zap', 'category' => 'security'],
            ['name' => 'Fire Alarm', 'icon' => 'Flame', 'category' => 'security'],

            // ENTERTAINMENT
            ['name' => 'Billiard', 'icon' => 'Target', 'category' => 'entertainment'],
            ['name' => 'Karaoke', 'icon' => 'Mic', 'category' => 'entertainment'],
            ['name' => 'Game Room', 'icon' => 'Gamepad2', 'category' => 'entertainment'],
            ['name' => 'Movie Room', 'icon' => 'Clapperboard', 'category' => 'entertainment'],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(['name' => $facility['name']], $facility);
        }
    }
}
