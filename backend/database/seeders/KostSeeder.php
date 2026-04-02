<?php

namespace Database\Seeders;

use App\Models\Kost;
use App\Models\User;
use App\Models\Facility;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KostSeeder extends Seeder
{
    public function run(): void
    {
        $owners = User::role('owner')->pluck('id');
        $facilities = Facility::all();

        // 1. JAKARTA PREMIUM KOSTS
        $jakartaKosts = [
            ['name' => 'The Signature SCBD', 'city' => 'Jakarta Selatan', 'district' => 'Senayan', 'price' => 8500000, 'lat' => -6.223, 'lng' => 106.808],
            ['name' => 'Royal Residence Kemang', 'city' => 'Jakarta Selatan', 'district' => 'Kemang', 'price' => 12000000, 'lat' => -6.262, 'lng' => 106.814],
            ['name' => 'Elite Suites Kuningan', 'city' => 'Jakarta Selatan', 'district' => 'Kuningan', 'price' => 7500000, 'lat' => -6.226, 'lng' => 106.827],
            ['name' => 'Luxury Haven Menteng', 'city' => 'Jakarta Pusat', 'district' => 'Menteng', 'price' => 15000000, 'lat' => -6.191, 'lng' => 106.833],
            ['name' => 'Golden Nest Senopati', 'city' => 'Jakarta Selatan', 'district' => 'Senopati', 'price' => 10000000, 'lat' => -6.230, 'lng' => 106.803],
            ['name' => 'Sultan Suite Kelapa Gading', 'city' => 'Jakarta Utara', 'district' => 'Kelapa Gading', 'price' => 6500000, 'lat' => -6.160, 'lng' => 106.901],
            ['name' => 'Dream Place PIK', 'city' => 'Jakarta Utara', 'district' => 'Pantai Indah Kapuk', 'price' => 9000000, 'lat' => -6.111, 'lng' => 106.738],
            ['name' => 'Premier Living Dharmawangsa', 'city' => 'Jakarta Selatan', 'district' => 'Dharmawangsa', 'price' => 11000000, 'lat' => -6.244, 'lng' => 106.801],
            ['name' => 'Elite Quarters Fatmawati', 'city' => 'Jakarta Selatan', 'district' => 'Fatmawati', 'price' => 5500000, 'lat' => -6.281, 'lng' => 106.791],
            ['name' => 'Royal Lodge Cipete', 'city' => 'Jakarta Selatan', 'district' => 'Cipete', 'price' => 4800000, 'lat' => -6.273, 'lng' => 106.803],
        ];

        foreach ($jakartaKosts as $data) {
            $kost = Kost::create([
                'owner_id' => $owners->random(),
                'name' => $data['name'],
                'address' => 'Jl. SCBD Lot ' . rand(1, 40) . ', ' . $data['city'],
                'city' => $data['city'],
                'district' => $data['district'],
                'latitude' => $data['lat'],
                'longitude' => $data['lng'],
                'type' => rand(1, 100) <= 40 ? 'mixed' : (rand(1, 2) == 1 ? 'male' : 'female'),
                'total_rooms' => $rooms = rand(10, 40),
                'available_rooms' => rand(0, $rooms),
                'price_monthly' => $data['price'],
                'price_weekly' => round($data['price'] * 0.35, -3),
                'price_daily' => round($data['price'] * 0.12, -3),
                'description' => "Kost premium di jantung bisnis " . $data['city'] . ". Dilengkapi fasilitas bintang 5 dan keamanan 24 jam. Sangat cocok bagi profesional yang mengutamakan kenyamanan dan gengsi.",
                'rules' => "Tidak menerima hewan peliharaan. Tidak ada jam malam. Tamu dilarang menginap tanpa izin.",
                'status' => 'active',
                'featured' => true,
            ]);

            // Assign random facilities
            $kost->facilities()->attach($facilities->random(rand(8, 15))->pluck('id'));
        }

        // 2. SURABAYA/BANDUNG/OTHERS (Random Premium Data via Factory)
        Kost::factory(490)->create()->each(function ($kost) use ($facilities) {
            $kost->facilities()->attach($facilities->random(rand(5, 12))->pluck('id'));
        });
    }
}
