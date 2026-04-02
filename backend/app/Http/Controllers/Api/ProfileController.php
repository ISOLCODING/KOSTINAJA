<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PointsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function __construct(protected PointsService $pointsService) {}

    /** GET /api/profile */
    public function show(Request $request)
    {
        $user = $request->user()->load(['roles', 'points']);
        return response()->json(['data' => $user]);
    }

    /** PUT /api/profile */
    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        $user->update($validated);

        return response()->json(['message' => 'Profil berhasil diperbarui.', 'data' => $user->fresh()]);
    }

    /** POST /api/profile/avatar */
    public function uploadAvatar(Request $request)
    {
        $request->validate(['avatar' => 'required|image|max:2048']);

        $user = $request->user();
        $path = $request->file('avatar')->store('avatars', 'public');
        $user->update(['avatar' => $path]);

        return response()->json([
            'message'    => 'Avatar berhasil diperbarui.',
            'avatar_url' => asset('storage/' . $path),
        ]);
    }

    /** PUT /api/profile/change-password */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password'         => 'required|string|min:8|confirmed',
        ]);

        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['message' => 'Password saat ini tidak sesuai.'], 422);
        }

        $user->update(['password' => Hash::make($request->password)]);
        $user->tokens()->delete();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message'      => 'Password berhasil diubah.',
            'access_token' => $token,
        ]);
    }

    /** GET /api/profile/points */
    public function points(Request $request)
    {
        $summary      = $this->pointsService->getPointsSummary($request->user()->id);
        $transactions = $request->user()
            ->pointsTransactions()
            ->orderByDesc('created_at')
            ->paginate(15);

        return response()->json(['summary' => $summary, 'transactions' => $transactions]);
    }

    /** GET /api/profile/stats */
    public function stats(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'data' => [
                'total_bookings'    => $user->bookings()->count(),
                'active_bookings'   => $user->bookings()->whereIn('status', ['pending', 'confirmed'])->count(),
                'completed_bookings'=> $user->bookings()->where('status', 'completed')->count(),
                'total_reviews'     => $user->reviews()->count(),
                'total_favorites'   => $user->favorites()->count(),
                'points_balance'    => $user->points?->balance ?? 0,
                'member_since'      => $user->created_at->toDateString(),
            ],
        ]);
    }
}
