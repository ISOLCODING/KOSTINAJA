<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    public function sendNotification(int $userId, string $type, string $title, string $message, ?string $link = null, ?string $icon = null): Notification
    {
        // Send in-app notification
        $notification = Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'link' => $link,
            'icon' => $icon,
            'is_read' => false,
            'email_sent' => false
        ]);

        return $notification;
    }

    public function sendEmailNotification(int $userId, string $subject, string $template, array $data): void
    {
        $user = User::find($userId);
        if ($user) {
            // Mail::to($user->email)->send(new NotificationMail($subject, $template, $data));
            // In a real app we dispatch a mailer job
        }
    }

    public function sendBookingNotification(int $bookingId, string $event): void
    {
        $booking = \App\Models\Booking::with(['user', 'kost.owner'])->find($bookingId);
        if (!$booking) return;

        if ($event === 'created') {
            // notify owner
            $this->sendNotification(
                $booking->kost->owner_id,
                'booking',
                "New Booking Request",
                "You have a new booking request for {$booking->kost->name} from {$booking->user->name}",
                "/dashboard/bookings/{$booking->id}",
                "heroicon-o-calendar"
            );
        } elseif ($event === 'confirmed') {
            // notify user
            $this->sendNotification(
                $booking->user_id,
                'booking',
                "Booking Confirmed",
                "Your booking for {$booking->kost->name} has been confirmed. You can now proceed to stay.",
                "/dashboard/bookings/{$booking->id}",
                "heroicon-o-check-circle"
            );
        }
    }

    public function sendChatNotification(int $messageId): void
    {
        $message = \App\Models\ChatMessage::with('thread')->find($messageId);
        if (!$message) return;

        // Determine recipient
        $recipientId = $message->thread->participant_one == $message->sender_id 
            ? $message->thread->participant_two 
            : $message->thread->participant_one;

        $this->sendNotification(
            $recipientId,
            'chat',
            "New Message",
            "You received a new message.",
            "/dashboard/chat/{$message->thread_id}",
            "heroicon-o-chat-bubble-left-ellipsis"
        );
    }
}
