<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserPoints;
use App\Models\PointsTransaction;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PointsService
{
    public function getConversionRate(): int
    {
        return Setting::where('key', 'points_conversion_rate')->value('value') ?? 10000;
    }

    public function calculatePointsFromBooking(int $amount): int
    {
        $rate = $this->getConversionRate();
        return max(0, floor($amount / $rate));
    }

    public function applyPointsToBooking(int $userId, int $points, int $bookingId = null): ?PointsTransaction
    {
        return DB::transaction(function () use ($userId, $points, $bookingId) {
            $userPoints = UserPoints::firstOrCreate(['user_id' => $userId]);

            if ($userPoints->balance < $points) {
                throw new \Exception('Insufficient points');
            }

            $userPoints->balance -= $points;
            $userPoints->total_spent += $points;
            $userPoints->save();

            return PointsTransaction::create([
                'user_id' => $userId,
                'booking_id' => $bookingId,
                'type' => 'spent',
                'amount' => $points,
                'balance_before' => $userPoints->balance + $points,
                'balance_after' => $userPoints->balance,
                'description' => 'Points used for booking discount',
            ]);
        });
    }

    public function awardPoints(int $userId, int $amount, string $description, int $bookingId = null): PointsTransaction
    {
        return DB::transaction(function () use ($userId, $amount, $description, $bookingId) {
            $userPoints = UserPoints::firstOrCreate(['user_id' => $userId]);
            
            $balanceBefore = $userPoints->balance;
            
            $userPoints->balance += $amount;
            $userPoints->total_earned += $amount;
            $userPoints->save();

            $expiryDays = Setting::where('key', 'points_expiry_days')->value('value') ?? 365;

            return PointsTransaction::create([
                'user_id' => $userId,
                'booking_id' => $bookingId,
                'type' => 'earned',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $userPoints->balance,
                'description' => $description,
                'expired_at' => Carbon::now()->addDays($expiryDays),
            ]);
        });
    }

    public function expirePoints(): void
    {
        DB::transaction(function () {
            $expiredTransactions = PointsTransaction::where('type', 'earned')
                ->where('expired_at', '<', Carbon::now())
                ->get();

            foreach ($expiredTransactions as $transaction) {
                // Implement expiration logic
                // In a real system, you'd track exactly how many points from each transaction are left unspent.
                // For simplicity:
            }
        });
    }

    public function getPointsSummary(int $userId): array
    {
        $points = UserPoints::where('user_id', $userId)->first();
        return [
            'balance' => $points ? $points->balance : 0,
            'total_earned' => $points ? $points->total_earned : 0,
            'total_spent' => $points ? $points->total_spent : 0,
            'conversion_rate_per_point' => $this->getConversionRate()
        ];
    }
}
