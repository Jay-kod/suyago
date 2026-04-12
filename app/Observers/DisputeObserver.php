<?php

namespace App\Observers;

use App\Models\Dispute;
use App\Models\Conversation;
use App\Services\Notifications\NotificationDispatcher;
use App\Services\Chat\ConversationService;

class DisputeObserver
{
    public function created(Dispute $dispute): void
    {
        // Notify Vendor a dispute was raised
        if ($dispute->order && $dispute->order->vendor && $dispute->order->vendor->user) {
            NotificationDispatcher::dispatch(
                $dispute->order->vendor->user,
                'system_alerts',
                'Dispute Raised ⚠️',
                'A dispute has been raised on order #' . $dispute->order->reference,
                ['action_url' => '/vendor/dashboard/disputes/' . $dispute->id]
            );
        }

        // Auto-Open Conversation logic
        $chatService = app(ConversationService::class);
        $chatService->startDisputeConversation($dispute);
    }

    public function updated(Dispute $dispute): void
    {
        if ($dispute->isDirty('status')) {
            // Notify Customer of status change
            if ($dispute->customer) {
                NotificationDispatcher::dispatch(
                    $dispute->customer,
                    'system_alerts',
                    'Dispute Updated 📢',
                    'Your dispute status changed to ' . ucfirst($dispute->status),
                    ['action_url' => '/customer/dashboard/disputes/' . $dispute->id]
                );
            }

            // Auto-Close Conversation logic when dispute is resolved or rejected
            if (in_array($dispute->status, ['resolved', 'rejected'])) {
                $chatService = app(ConversationService::class);
                $conversation = Conversation::where('type', 'dispute')->where('reference_id', $dispute->id)->first();
                if ($conversation && $conversation->status === 'open') {
                    $chatService->closeConversation($conversation);
                }
            }
        }
    }
}
