<?php

namespace Database\Seeders;

use App\Models\ChatThread;
use App\Models\ChatMessage;
use App\Models\Kost;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ChatSeeder extends Seeder
{
    public function run(): void
    {
        $tenants = User::role('tenant')->take(200)->get();
        $owners = User::role('owner')->take(50)->get();
        $kosts = Kost::all();

        for ($i = 0; $i < 500; $i++) {
            $tenant = $tenants->random();
            $owner = $owners->random();
            $kost = $kosts->random();

            $thread = ChatThread::create([
                'participant_one' => $tenant->id,
                'participant_two' => $owner->id,
                'kost_id' => $kost->id,
                'last_message' => 'Chat ' . ($i + 1),
                'last_message_at' => now(),
            ]);

            $msgs = rand(3, 15);
            for ($j = 0; $j < $msgs; $j++) {
                ChatMessage::create([
                    'thread_id' => $thread->id,
                    'sender_id' => rand(1, 2) == 1 ? $tenant->id : $owner->id,
                    'message' => 'Halo, ini pesan ke-' . ($j + 1) . ' di thread ini.',
                    'type' => 'text',
                    'is_read' => true,
                    'read_at' => now(),
                ]);
            }
        }
    }
}
