<?php

namespace Database\Factories;

use App\Models\PointsTransaction;
use App\Models\User;
use App\Models\Booking;
use App\Models\UserPoints;
use Illuminate\Database\Eloquent\Factories\Factory;

class PointsTransactionFactory extends Factory
{
    public function definition(): array
    {
        $user = User::where('role', 'tenant')->inRandomOrder()->first();
        if (!$user) return [];

        $type = $this->faker->randomElement(['earned', 'spent']);
        $amount = $type === 'earned' ? rand(100, 5000) : rand(50, 1000);
        
        $userPoints = UserPoints::firstOrCreate(['user_id' => $user->id]);

        return [
            'user_id' => $user->id,
            'booking_id' => Booking::where('user_id', $user->id)->inRandomOrder()->first()?->id,
            'type' => $type,
            'amount' => $amount,
            'balance_before' => $userPoints->balance,
            'balance_after' => $type === 'earned' ? $userPoints->balance + $amount : $userPoints->balance - $amount,
            'description' => $type === 'earned' ? 'Rewards for booking completed' : 'Reedemed for discount',
        ];
    }
}
