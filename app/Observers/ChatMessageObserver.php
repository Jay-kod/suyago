<?php

namespace App\Observers;

use App\Models\ChatMessage;
use App\Services\Notifications\NotificationDispatcher;

class ChatMessageObserver
{
    public function created(ChatMessage $message): void
    {
        // Get conversation and notify other participants
        if ($message->conversation) {
            foreach ($message->conversation->participants as $participant) {
                if ($participant->user_id !== $message->sender_id) {
                    NotificationDispatcher::dispatch(
                        $participant->user,
                        'chat_pings',
                        'New Message 💬',
                        'You received a new chat message.',
                        ['action_url' => '/chat/' . $message->conversation_id]
                    );
                }
            }
        }
    }
}
