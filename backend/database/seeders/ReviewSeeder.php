<?php

namespace Database\Seeders;

use App\Models\Review;
use App\Models\Booking;
use App\Models\Kost;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $completedBookings = Booking::where('status', 'completed')->take(1500)->get();

        foreach ($completedBookings as $booking) {
            Review::factory()->create([
                'kost_id' => $booking->kost_id,
                'user_id' => $booking->user_id,
                'booking_id' => $booking->id,
            ]);
        }
    }
}
