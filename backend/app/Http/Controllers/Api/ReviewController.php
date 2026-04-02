<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Kost;
use App\Models\Booking;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /** GET /api/kosts/{id}/reviews - Public list */
    public function index(Request $request, $id)
    {
        $kost = Kost::findOrFail($id);

        $reviews = Review::with('user:id,name,avatar')
            ->where('kost_id', $kost->id)
            ->where('status', 'published')
            ->orderByDesc('created_at')
            ->paginate(10);

        $summary = [
            'average' => round($kost->average_rating, 1),
            'total'   => $kost->reviews()->where('status', 'published')->count(),
            'breakdown' => Review::where('kost_id', $kost->id)
                ->where('status', 'published')
                ->selectRaw('rating, count(*) as count')
                ->groupBy('rating')
                ->pluck('count', 'rating'),
        ];

        return response()->json([
            'summary' => $summary,
            'data'    => $reviews,
        ]);
    }

    /** POST /api/kosts/{kostId}/reviews */
    public function store(Request $request, $kostId)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'required|string|min:10|max:1000',
        ]);

        $kost    = Kost::findOrFail($kostId);
        $booking = Booking::where('id', $request->booking_id)
            ->where('user_id', $request->user()->id)
            ->where('kost_id', $kost->id)
            ->where('status', 'completed')
            ->firstOrFail();

        if ($booking->review) {
            return response()->json(['message' => 'Anda sudah memberikan ulasan untuk booking ini.'], 422);
        }

        $review = Review::create([
            'kost_id'    => $kost->id,
            'user_id'    => $request->user()->id,
            'booking_id' => $booking->id,
            'rating'     => $request->rating,
            'comment'    => $request->comment,
            'status'     => 'published',
        ]);

        // Update rata-rata rating kost
        $avg = Review::where('kost_id', $kost->id)->where('status', 'published')->avg('rating');
        $total = Review::where('kost_id', $kost->id)->where('status', 'published')->count();
        $kost->update(['average_rating' => round($avg, 1), 'total_reviews' => $total]);

        return response()->json([
            'message' => 'Ulasan berhasil ditambahkan.',
            'data'    => $review->load('user:id,name,avatar'),
        ], 201);
    }

    /** PUT /api/reviews/{id} */
    public function update(Request $request, $id)
    {
        $review = Review::where('user_id', $request->user()->id)->findOrFail($id);

        $request->validate([
            'rating'  => 'sometimes|integer|min:1|max:5',
            'comment' => 'sometimes|string|min:10|max:1000',
        ]);

        $review->update($request->only('rating', 'comment'));

        // Update rata-rata
        $avg = Review::where('kost_id', $review->kost_id)->where('status', 'published')->avg('rating');
        $review->kost->update(['average_rating' => round($avg, 1)]);

        return response()->json(['message' => 'Ulasan berhasil diperbarui.', 'data' => $review]);
    }

    /** DELETE /api/reviews/{id} */
    public function destroy(Request $request, $id)
    {
        $review = Review::where('user_id', $request->user()->id)->findOrFail($id);
        $kostId = $review->kost_id;
        $review->delete();

        $avg   = Review::where('kost_id', $kostId)->where('status', 'published')->avg('rating');
        $total = Review::where('kost_id', $kostId)->where('status', 'published')->count();
        Kost::where('id', $kostId)->update(['average_rating' => round($avg ?? 0, 1), 'total_reviews' => $total]);

        return response()->json(['message' => 'Ulasan berhasil dihapus.']);
    }

    /** POST /api/reviews/{id}/reply - Owner membalas ulasan */
    public function reply(Request $request, $id)
    {
        $review = Review::with('kost')->findOrFail($id);

        // Hanya owner kost atau admin
        $user = $request->user();
        if (!$user->hasRole('super_admin') && $review->kost->owner_id !== $user->id) {
            abort(403, 'Anda tidak berhak membalas ulasan ini.');
        }

        $request->validate(['reply' => 'required|string|max:500']);

        $review->update([
            'reply'      => $request->reply,
            'reply_by'   => $user->id,
            'replied_at' => now(),
        ]);

        return response()->json(['message' => 'Balasan berhasil dikirim.', 'data' => $review]);
    }
}
