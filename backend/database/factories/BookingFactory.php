<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Kost;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BookingFactory extends Factory
{
    public function definition(): array
    {
        $kost = Kost::inRandomOrder()->first() ?? Kost::factory()->create();
        $user = User::where('status', 'active')->inRandomOrder()->first() ?? User::factory()->create();
        
        $durationMonths = rand(1, 12);
        $totalPrice = $kost->price_monthly * $durationMonths;
        
        $discount = rand(1, 100) <= 20 ? rand(50000, 500000) : 0;
        $pointsDiscount = rand(1, 100) <= 15 ? rand(20000, 200000) : 0;
        $finalPrice = max(0, $totalPrice - $discount - $pointsDiscount);

        $statusProb = rand(1, 100);
        if ($statusProb <= 15) $status = 'pending';
        elseif ($statusProb <= 55) $status = 'confirmed';
        elseif ($statusProb <= 85) $status = 'completed';
        elseif ($statusProb <= 95) $status = 'cancelled';
        elseif ($statusProb <= 98) $status = 'rejected';
        else $status = 'expired';

        $startDate = $this->faker->dateTimeBetween('-30 days', '+90 days');
        $endDate = (clone $startDate)->modify("+{$durationMonths} months");

        return [
            'kost_id' => $kost->id,
            'user_id' => $user->id,
            'booking_code' => 'KST-' . strtoupper(Str::random(8)),
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'duration_months' => $durationMonths,
            'total_price' => $totalPrice,
            'discount' => $discount,
            'points_discount' => $pointsDiscount,
            'final_price' => $finalPrice,
            'status' => $status,
            'notes' => rand(1, 100) <= 30 ? $this->faker->sentence() : null,
            'payment_proof' => in_array($status, ['confirmed', 'completed']) ? 'proofs/sample_payment.jpg' : null,
            'payment_method' => $this->faker->randomElement(['transfer', 'cod', 'points']),
            'confirmed_at' => in_array($status, ['confirmed', 'completed']) ? now() : null,
            'rejected_at' => $status === 'rejected' ? now() : null,
            'rejected_reason' => $status === 'rejected' ? 'Bukti transfer tidak valid' : null,
            'cancelled_at' => $status === 'cancelled' ? now() : null,
            'completed_at' => $status === 'completed' ? $endDate : null,
        ];
    }
}
