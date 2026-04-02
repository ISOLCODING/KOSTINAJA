<?php

namespace Database\Factories;

use App\Models\ChatMessage;
use App\Models\ChatThread;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ChatMessageFactory extends Factory
{
    public function definition(): array
    {
        $thread = ChatThread::inRandomOrder()->first();
        if (!$thread) return [];

        $senderId = $this->faker->randomElement([$thread->participant_one, $thread->participant_two]);

        $messages = [
            "Selamat pagi, kostnya masih tersedia?",
            "Masih tersedia kak. Bisa langsung survey.",
            "Boleh minta share location kostnya?",
            "Lokasinya ada di maps kak.",
            "Untuk harga net per bulan berapa ya?",
            "Nanti bisa kami bicarakan saat survey kak.",
        ];

        return [
            'thread_id' => $thread->id,
            'sender_id' => $senderId,
            'message' => $this->faker->randomElement($messages),
            'type' => 'text',
            'is_read' => rand(1, 100) <= 80,
            'read_at' => now(),
        ];
    }
}
