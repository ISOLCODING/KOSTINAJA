<?php

namespace Database\Seeders;

use App\Models\PointsTransaction;
use App\Models\User;
use App\Models\UserPoints;
use App\Models\Booking;
use Illuminate\Database\Seeder;

class PointsSeeder extends Seeder
{
    public function run(): void
    {
        $tenants = User::role('tenant')->get();

        foreach ($tenants as $tenant) {
            $userPoints = UserPoints::firstOrCreate([
                'user_id' => $tenant->id,
            ], [
                'balance' => 0,
                'total_earned' => 0,
                'total_spent' => 0,
            ]);

            // Add history for some bookings
            $completedBookings = Booking::where('user_id', $tenant->id)
                ->where('status', 'completed')->get();

            foreach ($completedBookings as $booking) {
                $earned = floor($booking->final_price / 10000);
                PointsTransaction::create([
                    'user_id' => $tenant->id,
                    'booking_id' => $booking->id,
                    'type' => 'earned',
                    'amount' => $earned,
                    'balance_before' => $userPoints->balance,
                    'balance_after' => $userPoints->balance + $earned,
                    'description' => 'Rewards from booking: ' . $booking->booking_code,
                ]);

                $userPoints->balance += $earned;
                $userPoints->total_earned += $earned;
                $userPoints->save();
            }
        }
    }
}
