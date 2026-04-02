<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Kost;
use App\Services\BookingService;
use App\Services\PointsService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function __construct(
        protected BookingService $bookingService,
        protected PointsService $pointsService,
        protected NotificationService $notificationService,
    ) {}

    /** GET /api/bookings - Riwayat booking tenant */
    public function index(Request $request)
    {
        $bookings = Booking::with(['kost:id,name,slug,city,price_monthly', 'kost.media'])
            ->where('user_id', $request->user()->id)
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->orderByDesc('created_at')
            ->paginate(10);

        return response()->json($bookings);
    }

    /** GET /api/bookings/{id} */
    public function show(Request $request, $id)
    {
        $booking = Booking::with([
            'kost.media', 'kost.owner:id,name,phone',
            'review', 'pointsTransaction',
        ])
        ->where('user_id', $request->user()->id)
        ->findOrFail($id);

        return response()->json(['data' => $booking]);
    }

    /** POST /api/bookings/check-availability */
    public function checkAvailability(Request $request)
    {
        $request->validate([
            'kost_id'         => 'required|exists:kost,id',
            'start_date'      => 'required|date|after_or_equal:today',
            'duration_months' => 'required|integer|min:1|max:24',
            'use_points'      => 'boolean',
        ]);

        $available = $this->bookingService->checkAvailability(
            $request->kost_id, $request->start_date, $request->duration_months
        );

        if (!$available) {
            return response()->json([
                'available' => false,
                'message'   => 'Tidak ada kamar tersedia untuk tanggal tersebut.',
            ]);
        }

        $pricing = $this->bookingService->calculatePrice(
            $request->kost_id,
            $request->duration_months,
            $request->boolean('use_points'),
            $request->user()
        );

        return response()->json(['available' => true, 'pricing' => $pricing]);
    }

    /** POST /api/bookings - Buat booking baru */
    public function store(Request $request)
    {
        $request->validate([
            'kost_id'          => 'required|exists:kost,id',
            'start_date'       => 'required|date|after_or_equal:today',
            'duration_months'  => 'required|integer|min:1|max:24',
            'use_points'       => 'boolean',
            'payment_method'   => 'required|in:transfer,cod,points',
            'special_requests' => 'nullable|string|max:500',
        ]);

        $user = $request->user();

        if (!$this->bookingService->checkAvailability(
            $request->kost_id, $request->start_date, $request->duration_months
        )) {
            return response()->json(['message' => 'Kost sudah tidak tersedia untuk tanggal ini.'], 422);
        }

        $pricing = $this->bookingService->calculatePrice(
            $request->kost_id,
            $request->duration_months,
            $request->boolean('use_points'),
            $user
        );

        $endDate = Carbon::parse($request->start_date)->addMonths($request->duration_months);

        $booking = DB::transaction(function () use ($request, $user, $pricing, $endDate) {
            $booking = Booking::create([
                'booking_code'     => 'BK-' . strtoupper(Str::random(8)),
                'kost_id'          => $request->kost_id,
                'user_id'          => $user->id,
                'start_date'       => $request->start_date,
                'end_date'         => $endDate->toDateString(),
                'duration_months'  => $request->duration_months,
                'total_price'      => $pricing['total_price'],
                'discount'         => $pricing['discount'],
                'points_discount'  => $pricing['points_discount'],
                'final_price'      => $pricing['final_price'],
                'status'           => 'pending',
                'payment_method'   => $request->payment_method,
                'payment_status'   => 'unpaid',
                'special_requests' => $request->special_requests,
            ]);

            // Kurangi poin jika dipakai
            if ($pricing['points_used'] > 0) {
                $this->pointsService->applyPointsToBooking($user->id, $pricing['points_used'], $booking->id);
            }

            return $booking;
        });

        $this->notificationService->sendBookingNotification($booking->id, 'created');

        return response()->json([
            'message'  => 'Booking berhasil dibuat!',
            'data'     => $booking->load('kost:id,name,city'),
            'pricing'  => $pricing,
        ], 201);
    }

    /** POST /api/bookings/{id}/cancel */
    public function cancel(Request $request, $id)
    {
        $booking = Booking::where('user_id', $request->user()->id)->findOrFail($id);

        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return response()->json(['message' => 'Booking tidak dapat dibatalkan.'], 422);
        }

        $booking->update([
            'status'       => 'cancelled',
            'cancelled_at' => now(),
        ]);

        return response()->json(['message' => 'Booking berhasil dibatalkan.', 'data' => $booking]);
    }

    /** POST /api/bookings/{id}/payment - Upload bukti bayar */
    public function uploadPayment(Request $request, $id)
    {
        $booking = Booking::where('user_id', $request->user()->id)->findOrFail($id);

        $request->validate([
            'payment_proof' => 'required|image|max:5120',
        ]);

        $path = $request->file('payment_proof')->store('payment-proofs', 'public');
        $booking->update([
            'payment_proof'  => $path,
            'payment_status' => 'partial',
        ]);

        $this->notificationService->sendBookingNotification($booking->id, 'payment_uploaded');

        return response()->json(['message' => 'Bukti pembayaran berhasil diupload.', 'data' => $booking]);
    }

    // ─── Owner Actions ────────────────────────────────────────────────────────

    /** GET /api/owner/bookings */
    public function ownerBookings(Request $request)
    {
        $user = $request->user();

        if (!$user->hasAnyRole(['owner', 'super_admin'])) {
            abort(403);
        }

        $kostIds = $user->hasRole('super_admin')
            ? Kost::pluck('id')
            : $user->kosts()->pluck('id');

        $bookings = Booking::with(['kost:id,name', 'user:id,name,phone,avatar'])
            ->whereIn('kost_id', $kostIds)
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->kost_id, fn($q) => $q->where('kost_id', $request->kost_id))
            ->orderByDesc('created_at')
            ->paginate(15);

        return response()->json($bookings);
    }

    /** POST /api/owner/bookings/{id}/confirm */
    public function confirm(Request $request, $id)
    {
        $booking = $this->findOwnerBooking($request, $id);

        if ($booking->status !== 'pending') {
            return response()->json(['message' => 'Hanya booking pending yang bisa dikonfirmasi.'], 422);
        }

        $this->bookingService->confirmBooking($booking);
        $this->notificationService->sendBookingNotification($booking->id, 'confirmed');

        return response()->json(['message' => 'Booking berhasil dikonfirmasi.', 'data' => $booking->fresh()]);
    }

    /** POST /api/owner/bookings/{id}/reject */
    public function reject(Request $request, $id)
    {
        $booking = $this->findOwnerBooking($request, $id);
        $request->validate(['reason' => 'required|string|max:500']);

        $booking->update([
            'status'          => 'rejected',
            'rejected_at'     => now(),
            'rejected_reason' => $request->reason,
        ]);

        $this->notificationService->sendBookingNotification($booking->id, 'rejected');

        return response()->json(['message' => 'Booking telah ditolak.', 'data' => $booking->fresh()]);
    }

    /** POST /api/owner/bookings/{id}/complete */
    public function complete(Request $request, $id)
    {
        $booking = $this->findOwnerBooking($request, $id);

        if ($booking->status !== 'confirmed') {
            return response()->json(['message' => 'Hanya booking terkonfirmasi yang bisa diselesaikan.'], 422);
        }

        $booking->update([
            'status'       => 'completed',
            'completed_at' => now(),
            'payment_status' => 'paid',
        ]);

        return response()->json(['message' => 'Booking telah selesai.', 'data' => $booking->fresh()]);
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    private function findOwnerBooking(Request $request, $id): Booking
    {
        $user    = $request->user();
        $kostIds = $user->hasRole('super_admin')
            ? Kost::pluck('id')
            : $user->kosts()->pluck('id');

        return Booking::whereIn('kost_id', $kostIds)->findOrFail($id);
    }
}
