<?php

namespace App\Services;

use App\Models\Kost;
use App\Models\Booking;
use App\Models\Setting;
use Carbon\Carbon;

class BookingService
{
    protected PointsService $pointsService;

    public function __construct(PointsService $pointsService)
    {
        $this->pointsService = $pointsService;
    }

    public function checkAvailability(int $kostId, string $startDate, int $durationMonths): bool
    {
        $kost = Kost::findOrFail($kostId);
        
        // Find bookings that overlap
        $start = Carbon::parse($startDate);
        $end = $start->copy()->addMonths($durationMonths);

        $activeBookingsCount = Booking::where('kost_id', $kostId)
            ->whereIn('status', ['confirmed', 'completed'])
            ->where(function ($q) use ($start, $end) {
                $q->whereBetween('start_date', [$start, $end])
                  ->orWhereBetween('end_date', [$start, $end])
                  ->orWhere(function ($q2) use ($start, $end) {
                      $q2->where('start_date', '<=', $start)
                         ->where('end_date', '>=', $end);
                  });
            })->count();

        return ($kost->total_rooms - $activeBookingsCount) > 0;
    }

    public function calculatePrice(int $kostId, int $durationMonths, bool $usePoints, User $user = null): array
    {
        $kost = Kost::findOrFail($kostId);
        
        $totalPrice = $kost->price_monthly * $durationMonths;
        $discount = 0; // future promotion logic
        $pointsDiscount = 0;
        
        if ($usePoints && $user) {
            $summary = $this->pointsService->getPointsSummary($user->id);
            if ($summary['balance'] > 0) {
                $maxPercent = Setting::where('key', 'max_points_discount_percent')->value('value') ?? 50;
                $maxPointsDiscountValue = ($totalPrice * $maxPercent) / 100;
                
                // 1 point = IDR 1
                $potentialDiscount = $summary['balance'];
                $pointsDiscount = min($potentialDiscount, $maxPointsDiscountValue);
            }
        }
        
        $finalPrice = $totalPrice - $discount - $pointsDiscount;
        
        return [
            'total_price' => $totalPrice,
            'discount' => $discount,
            'points_discount' => $pointsDiscount,
            'points_used' => $pointsDiscount, // assuming 1:1 for simplicity or apply rate
            'final_price' => max(0, $finalPrice),
        ];
    }

    public function confirmBooking(Booking $booking): void
    {
        $booking->update([
            'status' => 'confirmed',
            'confirmed_at' => now()
        ]);
        
        // Award points
        $pointsToAward = $this->pointsService->calculatePointsFromBooking($booking->total_price);
        if ($pointsToAward > 0) {
            $this->pointsService->awardPoints($booking->user_id, $pointsToAward, "Points earned from booking {$booking->booking_code}", $booking->id);
        }
    }

    public function autoExpirePendingBookings(): void
    {
        Booking::where('status', 'pending')
            ->where('created_at', '<', now()->subHours(24))
            ->update(['status' => 'expired']);
    }
}
