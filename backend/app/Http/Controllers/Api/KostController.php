<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kost;
use App\Models\Favorite;
use App\Models\Review;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KostController extends Controller
{
    /** GET /api/kosts - Daftar kost publik dengan filter & sort */
    public function index(Request $request)
    {
        $kosts = QueryBuilder::for(Kost::class)
            ->allowedFilters([
                'type',
                'city',
                'district',
                AllowedFilter::exact('status'),
                AllowedFilter::callback('price_min', fn($q, $v) => $q->where('price_monthly', '>=', $v)),
                AllowedFilter::callback('price_max', fn($q, $v) => $q->where('price_monthly', '<=', $v)),
                AllowedFilter::callback('has_facility', function($q, $v) {
                    $facilityIds = is_array($v) ? $v : explode(',', $v);
                    $q->whereHas('facilities', fn($fq) => $fq->whereIn('facilities.id', $facilityIds));
                }),
            ])
            ->allowedSorts([
                AllowedSort::field('price', 'price_monthly'),
                AllowedSort::field('rating', 'average_rating'),
                AllowedSort::field('newest', 'created_at'),
            ])
            ->where('status', 'active')
            ->with(['facilities:id,name,icon,category', 'media'])
            ->withCount('reviews')
            ->paginate($request->get('per_page', 15));

        return response()->json($kosts);
    }

    /** GET /api/kosts/featured */
    public function featured()
    {
        $kosts = Kost::where('status', 'active')
            ->where('featured', true)
            ->orderByDesc('average_rating')
            ->take(8)
            ->with(['facilities:id,name,icon', 'media'])
            ->get();

        return response()->json(['data' => $kosts]);
    }

    /** GET /api/kosts/search */
    public function search(Request $request)
    {
        $q = $request->get('q', '');

        $kosts = Kost::where('status', 'active')
            ->where(function($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                      ->orWhere('city', 'like', "%{$q}%")
                      ->orWhere('district', 'like', "%{$q}%")
                      ->orWhere('address', 'like', "%{$q}%");
            })
            ->with(['media'])
            ->paginate(10);

        return response()->json($kosts);
    }

    /** GET /api/kosts/{slug} */
    public function show($slug)
    {
        $kost = Kost::with([
            'facilities:id,name,icon,category',
            'reviews.user:id,name,avatar',
            'media',
            'owner:id,name,avatar,phone,created_at',
        ])
        ->where('slug', $slug)
        ->where('status', 'active')
        ->firstOrFail();

        // increment views
        $kost->increment('views_count');

        return response()->json(['data' => $kost]);
    }

    /** POST /api/owner/kosts */
    public function store(Request $request)
    {
        $this->authorizeOwner($request);

        $validated = $request->validate([
            'name'          => 'required|string|max:100',
            'type'          => 'required|in:male,female,mixed',
            'description'   => 'required|string',
            'address'       => 'required|string',
            'city'          => 'required|string',
            'district'      => 'nullable|string',
            'latitude'      => 'nullable|numeric',
            'longitude'     => 'nullable|numeric',
            'total_rooms'   => 'required|integer|min:1',
            'available_rooms' => 'required|integer|min:0',
            'price_monthly' => 'required|integer|min:0',
            'price_weekly'  => 'nullable|integer|min:0',
            'price_daily'   => 'nullable|integer|min:0',
            'rules'         => 'nullable|string',
            'facilities'    => 'nullable|array',
            'facilities.*'  => 'exists:facilities,id',
        ]);

        $kost = $request->user()->kosts()->create($validated);

        if ($request->has('facilities')) {
            $kost->facilities()->sync($request->facilities);
        }

        return response()->json([
            'message' => 'Kost berhasil ditambahkan, menunggu verifikasi.',
            'data'    => $kost->load('facilities'),
        ], 201);
    }

    /** PUT /api/owner/kosts/{id} */
    public function update(Request $request, $id)
    {
        $kost = $this->findOwnerKost($request, $id);

        $validated = $request->validate([
            'name'          => 'sometimes|string|max:100',
            'type'          => 'sometimes|in:male,female,mixed',
            'description'   => 'sometimes|string',
            'address'       => 'sometimes|string',
            'city'          => 'sometimes|string',
            'district'      => 'nullable|string',
            'latitude'      => 'nullable|numeric',
            'longitude'     => 'nullable|numeric',
            'total_rooms'   => 'sometimes|integer|min:1',
            'available_rooms' => 'sometimes|integer|min:0',
            'price_monthly' => 'sometimes|integer|min:0',
            'price_weekly'  => 'nullable|integer|min:0',
            'price_daily'   => 'nullable|integer|min:0',
            'rules'         => 'nullable|string',
        ]);

        $kost->update($validated);

        return response()->json([
            'message' => 'Kost berhasil diperbarui.',
            'data'    => $kost->fresh(['facilities', 'media']),
        ]);
    }

    /** DELETE /api/owner/kosts/{id} */
    public function destroy(Request $request, $id)
    {
        $kost = $this->findOwnerKost($request, $id);
        $kost->delete();

        return response()->json(['message' => 'Kost berhasil dihapus.']);
    }

    /** GET /api/owner/kosts */
    public function ownerKosts(Request $request)
    {
        $kosts = $request->user()
            ->kosts()
            ->withCount(['bookings', 'reviews'])
            ->with('media')
            ->paginate(10);

        return response()->json($kosts);
    }

    /** GET /api/owner/kosts/{id}/stats */
    public function kostStats(Request $request, $id)
    {
        $kost = $this->findOwnerKost($request, $id);

        $stats = [
            'total_bookings'    => $kost->bookings()->count(),
            'active_bookings'   => $kost->bookings()->whereIn('status', ['confirmed'])->count(),
            'total_revenue'     => $kost->bookings()->where('status', 'completed')->sum('final_price'),
            'average_rating'    => $kost->average_rating,
            'total_reviews'     => $kost->reviews()->count(),
            'views_count'       => $kost->views_count,
            'occupancy_rate'    => $kost->total_rooms > 0
                ? round(($kost->total_rooms - $kost->available_rooms) / $kost->total_rooms * 100, 1)
                : 0,
        ];

        return response()->json(['data' => $stats]);
    }

    /** POST /api/owner/kosts/{id}/media */
    public function uploadMedia(Request $request, $id)
    {
        $kost = $this->findOwnerKost($request, $id);

        $request->validate([
            'images'   => 'required|array|min:1',
            'images.*' => 'image|max:5120',
        ]);

        $uploaded = [];
        foreach ($request->file('images') as $image) {
            $media = $kost->addMedia($image)
                ->toMediaCollection('kosts');
            $uploaded[] = $media->getFullUrl();
        }

        return response()->json([
            'message' => count($uploaded) . ' foto berhasil diupload.',
            'urls'    => $uploaded,
        ]);
    }

    /** DELETE /api/owner/kosts/{id}/media/{mediaId} */
    public function deleteMedia(Request $request, $id, $mediaId)
    {
        $kost = $this->findOwnerKost($request, $id);
        $media = $kost->media()->findOrFail($mediaId);
        $media->delete();

        return response()->json(['message' => 'Foto berhasil dihapus.']);
    }

    /** PUT /api/owner/kosts/{id}/facilities */
    public function syncFacilities(Request $request, $id)
    {
        $kost = $this->findOwnerKost($request, $id);
        $request->validate(['facilities' => 'required|array', 'facilities.*' => 'exists:facilities,id']);

        $kost->facilities()->sync($request->facilities);

        return response()->json([
            'message'    => 'Fasilitas berhasil diperbarui.',
            'facilities' => $kost->facilities,
        ]);
    }

    /** GET /api/favorites */
    public function favorites(Request $request)
    {
        $favorites = $request->user()
            ->favoritedKosts()
            ->with(['media'])
            ->paginate(10);

        return response()->json($favorites);
    }

    /** POST /api/favorites/{kostId} */
    public function toggleFavorite(Request $request, $kostId)
    {
        $kost     = Kost::findOrFail($kostId);
        $userId   = $request->user()->id;
        $existing = Favorite::where('user_id', $userId)->where('kost_id', $kost->id)->first();

        if ($existing) {
            $existing->delete();
            return response()->json(['message' => 'Dihapus dari favorit', 'is_favorite' => false]);
        }

        Favorite::create(['user_id' => $userId, 'kost_id' => $kost->id]);
        return response()->json(['message' => 'Ditambahkan ke favorit', 'is_favorite' => true]);
    }

    // ─── Helpers ───────────────────────────────────────────────────────────────

    private function authorizeOwner(Request $request): void
    {
        if (!$request->user()->hasAnyRole(['owner', 'super_admin'])) {
            abort(403, 'Hanya pemilik kost yang dapat melakukan aksi ini.');
        }
    }

    private function findOwnerKost(Request $request, $id): Kost
    {
        $user = $request->user();

        if ($user->hasRole('super_admin')) {
            return Kost::findOrFail($id);
        }

        return Kost::where('owner_id', $user->id)->findOrFail($id);
    }
}
