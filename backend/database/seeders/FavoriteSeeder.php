<?php

namespace Database\Seeders;

use App\Models\Favorite;
use App\Models\Kost;
use App\Models\User;
use Illuminate\Database\Seeder;

class FavoriteSeeder extends Seeder
{
    public function run(): void
    {
        $tenants = User::role('tenant')->get();
        $kosts = Kost::all();

        foreach ($tenants as $tenant) {
            $favs = $kosts->random(rand(5, 20));
            foreach ($favs as $kost) {
                Favorite::firstOrCreate([
                    'user_id' => $tenant->id,
                    'kost_id' => $kost->id,
                ]);
            }
        }
    }
}
