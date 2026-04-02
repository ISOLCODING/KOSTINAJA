<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\KostController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\FacilityController;
use App\Http\Controllers\Api\SettingController;

/*
|--------------------------------------------------------------------------
| API Routes - Kostify Premium
|--------------------------------------------------------------------------
*/

// ─── Public Auth ─────────────────────────────────────────────────────────────
Route::post('/register',       [AuthController::class, 'register']);
Route::post('/login',          [AuthController::class, 'login']);
Route::post('/forgot-password',[AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

// ─── Public Kost ─────────────────────────────────────────────────────────────
Route::get('/kosts',              [KostController::class, 'index']);
Route::get('/kosts/featured',     [KostController::class, 'featured']);
Route::get('/kosts/search',       [KostController::class, 'search']);
Route::get('/kosts/{slug}',       [KostController::class, 'show']);
Route::get('/kosts/{id}/reviews', [ReviewController::class, 'index']);

// ─── Public Facilities ───────────────────────────────────────────────────────
Route::get('/facilities', [FacilityController::class, 'index']);

// ─── Authenticated Routes ────────────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout',       [AuthController::class, 'logout']);
    Route::get('/me',            [AuthController::class, 'me']);
    Route::post('/refresh-token',[AuthController::class, 'refreshToken']);

    // Profile
    Route::get('/profile',                    [ProfileController::class, 'show']);
    Route::put('/profile',                    [ProfileController::class, 'update']);
    Route::post('/profile/avatar',            [ProfileController::class, 'uploadAvatar']);
    Route::put('/profile/change-password',    [ProfileController::class, 'changePassword']);
    Route::get('/profile/points',             [ProfileController::class, 'points']);
    Route::get('/profile/stats',              [ProfileController::class, 'stats']);

    // Kost (Owner)
    Route::post('/owner/kosts',           [KostController::class, 'store']);
    Route::put('/owner/kosts/{id}',       [KostController::class, 'update']);
    Route::delete('/owner/kosts/{id}',    [KostController::class, 'destroy']);
    Route::get('/owner/kosts',            [KostController::class, 'ownerKosts']);
    Route::get('/owner/kosts/{id}/stats', [KostController::class, 'kostStats']);
    Route::post('/owner/kosts/{id}/media',[KostController::class, 'uploadMedia']);
    Route::delete('/owner/kosts/{id}/media/{mediaId}', [KostController::class, 'deleteMedia']);
    Route::put('/owner/kosts/{id}/facilities',   [KostController::class, 'syncFacilities']);

    // Bookings (Tenant)
    Route::get('/bookings',                      [BookingController::class, 'index']);
    Route::post('/bookings',                     [BookingController::class, 'store']);
    Route::get('/bookings/{id}',                 [BookingController::class, 'show']);
    Route::post('/bookings/check-availability',  [BookingController::class, 'checkAvailability']);
    Route::post('/bookings/{id}/cancel',         [BookingController::class, 'cancel']);
    Route::post('/bookings/{id}/payment',        [BookingController::class, 'uploadPayment']);

    // Bookings (Owner)
    Route::get('/owner/bookings',                [BookingController::class, 'ownerBookings']);
    Route::post('/owner/bookings/{id}/confirm',  [BookingController::class, 'confirm']);
    Route::post('/owner/bookings/{id}/reject',   [BookingController::class, 'reject']);
    Route::post('/owner/bookings/{id}/complete', [BookingController::class, 'complete']);

    // Reviews
    Route::post('/kosts/{kostId}/reviews',  [ReviewController::class, 'store']);
    Route::put('/reviews/{id}',             [ReviewController::class, 'update']);
    Route::delete('/reviews/{id}',          [ReviewController::class, 'destroy']);
    Route::post('/reviews/{id}/reply',      [ReviewController::class, 'reply']);

    // Favorites
    Route::get('/favorites',               [KostController::class, 'favorites']);
    Route::post('/favorites/{kostId}',     [KostController::class, 'toggleFavorite']);

    // Chat
    Route::get('/chats',                   [ChatController::class, 'threads']);
    Route::post('/chats',                  [ChatController::class, 'createThread']);
    Route::get('/chats/{threadId}',        [ChatController::class, 'messages']);
    Route::post('/chats/{threadId}',       [ChatController::class, 'sendMessage']);
    Route::post('/chats/{threadId}/read',  [ChatController::class, 'markRead']);

    // Notifications
    Route::get('/notifications',           [NotificationController::class, 'index']);
    Route::post('/notifications/{id}/read',[NotificationController::class, 'markRead']);
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead']);
    Route::delete('/notifications/{id}',   [NotificationController::class, 'destroy']);
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
});
