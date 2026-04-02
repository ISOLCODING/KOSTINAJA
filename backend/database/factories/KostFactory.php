<?php

namespace Database\Factories;

use App\Models\Kost;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class KostFactory extends Factory
{
    public function definition(): array
    {
        $namePrefixes = ['The Signature', 'Elite Suites', 'Luxury Haven', 'Golden Nest', 'Sultan Suite', 'Premier Living', 'Royal Residence', 'Dream Place', 'Luxe Quarters', 'Grand Nest'];
        $nameSuffixes = ['SCBD', 'Kuningan', 'Menteng', 'Senopati', 'Kemang', 'Dharmawangsa', 'Pondok Indah', 'Kelapa Gading', 'PIK', 'BSD'];
        
        $name = $this->faker->randomElement($namePrefixes) . ' ' . $this->faker->randomElement($nameSuffixes) . ' ' . Str::random(3);
        
        // Price distribution logic
        $prob = rand(1, 100);
        if ($prob <= 20) $price = rand(800000, 1500000); // Economy
        elseif ($prob <= 55) $price = rand(1500001, 3000000); // Standard
        elseif ($prob <= 85) $price = rand(3000001, 6000000); // Premium
        elseif ($prob <= 95) $price = rand(6000001, 10000000); // Luxury
        else $price = rand(10000001, 15000000); // Ultra Luxury

        $totalRooms = rand(5, 50);
        
        $cities = [
            'Jakarta Selatan', 'Jakarta Pusat', 'Jakarta Barat', 'Jakarta Timur', 'Jakarta Utara',
            'Surabaya', 'Bandung', 'Bekasi', 'Medan', 'Tangerang', 'Depok', 'Semarang',
            'Palembang', 'Yogyakarta', 'Malang', 'Solo', 'Denpasar', 'Makassar'
        ];

        return [
            'owner_id' => User::where('status', 'active')->inRandomOrder()->first()?->id ?? User::factory(),
            'name' => $name,
            'address' => $this->faker->address(),
            'city' => $this->faker->randomElement($cities),
            'district' => $this->faker->streetName(),
            'latitude' => $this->faker->latitude(-6.4, -6.1),
            'longitude' => $this->faker->longitude(106.6, 106.9),
            'type' => $this->faker->randomElement(['male', 'female', 'mixed']),
            'total_rooms' => $totalRooms,
            'available_rooms' => rand(0, $totalRooms),
            'price_monthly' => $price,
            'price_weekly' => rand(1, 100) <= 70 ? round($price * 0.3, -3) : null,
            'price_daily' => rand(1, 100) <= 50 ? round($price * 0.1, -3) : null,
            'description' => $this->faker->paragraphs(3, true),
            'rules' => $this->faker->sentence(10),
            'status' => $this->faker->randomElement(['active', 'active', 'active', 'inactive', 'pending']),
            'average_rating' => $this->faker->randomFloat(1, 3.5, 5.0),
            'total_reviews' => rand(0, 100),
            'featured' => rand(1, 100) <= 15,
            'views_count' => rand(0, 5000),
        ];
    }
}
