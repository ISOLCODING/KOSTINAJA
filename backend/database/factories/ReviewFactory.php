<?php

namespace Database\Factories;

use App\Models\Review;
use App\Models\Booking;
use App\Models\Kost;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    public function definition(): array
    {
        $ratingProb = rand(1, 100);
        if ($ratingProb <= 50) $rating = 5;
        elseif ($ratingProb <= 80) $rating = 4;
        elseif ($ratingProb <= 92) $rating = 3;
        elseif ($ratingProb <= 97) $rating = 2;
        else $rating = 1;

        $comments = [
            5 => ["Sangat puas dengan kostnya! Fasilitas lengkap, lokasi strategis, owner ramah. Recommended banget!", "Kostnya bersih, nyaman, dan aman. AC dingin, WiFi cepat. Cocok untuk profesional."],
            4 => ["Bagus cuma sayang parkirannya agak sempit. Sisanya ok.", "Cukup oke, cuma AC nya agak lambat dingin", "Kamar nyaman, lingkungan tenang."],
            3 => ["Cukup, cuma kebersihan di area umum kurang terjaga.", "Fasilitas sesuai harga lah.", "Biasa saja."],
            2 => ["Kurang recommended. Kamar sempit, AC tidak dingin.", "Kecewa karena fasilitas tidak sesuai foto."],
            1 => ["Tidak layak huni! Air mati terus dan owner tidak responsif.", "Sangat buruk."],
        ];

        $replies = ["Terima kasih reviewnya. Akan kami perbaiki.", "Maaf atas ketidaknyamanannya. Kami akan segera tindak lanjuti.", "Terima kasih masukannya. Kami akan evaluasi.", "Senang Anda puas dengan layanan kami!"];

        $booking = Booking::where('status', 'completed')->inRandomOrder()->first();
        if (!$booking) return [];

        $hasReply = rand(1, 100) <= 40;

        return [
            'kost_id' => $booking->kost_id,
            'user_id' => $booking->user_id,
            'booking_id' => $booking->id,
            'rating' => $rating,
            'comment' => $this->faker->randomElement($comments[$rating]),
            'reply' => $hasReply ? $this->faker->randomElement($replies) : null,
            'reply_by' => $hasReply ? Kost::find($booking->kost_id)->owner_id : null,
            'replied_at' => $hasReply ? now() : null,
            'photos' => rand(1, 100) <= 20 ? ['reviews/1.jpg', 'reviews/2.jpg'] : null,
            'status' => 'published',
        ];
    }
}
