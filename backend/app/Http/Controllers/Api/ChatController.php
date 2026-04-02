<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ChatThread;
use App\Models\ChatMessage;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChatController extends Controller
{
    public function __construct(protected NotificationService $notificationService) {}

    /** GET /api/chats - Daftar thread chat user */
    public function threads(Request $request)
    {
        $userId = $request->user()->id;

        $threads = ChatThread::with([
            'kost:id,name,slug',
            'participantOne:id,name,avatar',
            'participantTwo:id,name,avatar',
            'messages' => fn($q) => $q->latest()->limit(1),
        ])
        ->where('participant_one', $userId)
        ->orWhere('participant_two', $userId)
        ->orderByDesc('last_message_at')
        ->paginate(20);

        return response()->json($threads);
    }

    /** POST /api/chats - Buat thread baru */
    public function createThread(Request $request)
    {
        $request->validate([
            'recipient_id' => 'required|exists:users,id|different:' . $request->user()->id,
            'kost_id'      => 'nullable|exists:kost,id',
            'message'      => 'required|string|max:1000',
        ]);

        $userId      = $request->user()->id;
        $recipientId = $request->recipient_id;

        // Cek thread yang sudah ada
        $thread = ChatThread::where(function ($q) use ($userId, $recipientId) {
            $q->where('participant_one', $userId)->where('participant_two', $recipientId);
        })->orWhere(function ($q) use ($userId, $recipientId) {
            $q->where('participant_one', $recipientId)->where('participant_two', $userId);
        })->first();

        if (!$thread) {
            $thread = ChatThread::create([
                'participant_one' => $userId,
                'participant_two' => $recipientId,
                'kost_id'         => $request->kost_id,
                'last_message'    => $request->message,
                'last_message_at' => now(),
            ]);
        }

        // Kirim pesan pertama
        $msg = ChatMessage::create([
            'thread_id' => $thread->id,
            'sender_id' => $userId,
            'message'   => $request->message,
            'type'      => 'text',
        ]);

        $thread->update(['last_message' => $request->message, 'last_message_at' => now()]);
        $this->notificationService->sendChatNotification($msg->id);

        return response()->json([
            'message' => 'Thread chat berhasil dibuat.',
            'data'    => $thread->load(['participantOne:id,name,avatar', 'participantTwo:id,name,avatar']),
        ], 201);
    }

    /** GET /api/chats/{threadId} - Pesan dalam thread */
    public function messages(Request $request, $threadId)
    {
        $userId = $request->user()->id;
        $thread = $this->findAccessibleThread($threadId, $userId);

        $messages = ChatMessage::where('thread_id', $thread->id)
            ->with('sender:id,name,avatar')
            ->orderByDesc('created_at')
            ->paginate(50);

        return response()->json($messages);
    }

    /** POST /api/chats/{threadId} - Kirim pesan */
    public function sendMessage(Request $request, $threadId)
    {
        $userId = $request->user()->id;
        $thread = $this->findAccessibleThread($threadId, $userId);

        $request->validate([
            'message'    => 'required_without:attachment|nullable|string|max:1000',
            'attachment' => 'nullable|file|max:5120',
            'type'       => 'in:text,image,file',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('chat-attachments', 'public');
        }

        $msg = ChatMessage::create([
            'thread_id'  => $thread->id,
            'sender_id'  => $userId,
            'message'    => $request->message ?? '',
            'type'       => $request->get('type', 'text'),
            'attachment' => $attachmentPath,
        ]);

        $thread->update(['last_message' => $msg->message ?: '📎 Attachment', 'last_message_at' => now()]);
        $this->notificationService->sendChatNotification($msg->id);

        return response()->json([
            'message' => 'Pesan terkirim.',
            'data'    => $msg->load('sender:id,name,avatar'),
        ], 201);
    }

    /** POST /api/chats/{threadId}/read - Tandai sudah dibaca */
    public function markRead(Request $request, $threadId)
    {
        $userId = $request->user()->id;
        $thread = $this->findAccessibleThread($threadId, $userId);

        ChatMessage::where('thread_id', $thread->id)
            ->where('sender_id', '!=', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return response()->json(['message' => 'Pesan telah ditandai dibaca.']);
    }

    private function findAccessibleThread($threadId, $userId): ChatThread
    {
        return ChatThread::where('id', $threadId)
            ->where(function ($q) use ($userId) {
                $q->where('participant_one', $userId)
                  ->orWhere('participant_two', $userId);
            })
            ->firstOrFail();
    }
}
