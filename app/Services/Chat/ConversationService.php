<?php

namespace App\Services\Chat;

use App\Models\Conversation;
use App\Models\ConversationParticipant;
use App\Models\ChatMessage;
use App\Models\Order;
use App\Models\Dispute;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ConversationService
{
    /**
     * Start a delivery conversation between a customer and a rider.
     */
    public function startDeliveryConversation(Order $order): Conversation
    {
        return DB::transaction(function () use ($order) {
            $conversation = Conversation::updateOrCreate(
                [
                    'type' => 'delivery',
                    'reference_id' => $order->id,
                ],
                [
                    'status' => 'open',
                    'closed_at' => null,
                    'closed_by' => null,
                ]
            );

            // Add Participants (Customer and Rider)
            if ($order->customer_id) {
                ConversationParticipant::firstOrCreate([
                    'conversation_id' => $conversation->id,
                    'user_id' => $order->customer_id,
                ]);
            }

            if ($order->delivery && $order->delivery->rider_id) {
                ConversationParticipant::firstOrCreate([
                    'conversation_id' => $conversation->id,
                    'user_id' => $order->delivery->rider_id,
                ]);
            }

            return $conversation;
        });
    }

    /**
     * Start a dispute conversation between Customer, Vendor, and Admin.
     */
    public function startDisputeConversation(Dispute $dispute): Conversation
    {
        return DB::transaction(function () use ($dispute) {
            $conversation = Conversation::updateOrCreate(
                [
                    'type' => 'dispute',
                    'reference_id' => $dispute->id,
                ],
                [
                    'status' => 'open',
                    'closed_at' => null,
                    'closed_by' => null,
                ]
            );

            // Add Customer
            if ($dispute->customer_id) {
                ConversationParticipant::firstOrCreate([
                    'conversation_id' => $conversation->id,
                    'user_id' => $dispute->customer_id,
                ]);
            }

            // Add Vendor Owner
            if ($dispute->order && $dispute->order->vendor && $dispute->order->vendor->user_id) {
                ConversationParticipant::firstOrCreate([
                    'conversation_id' => $conversation->id,
                    'user_id' => $dispute->order->vendor->user_id,
                ]);
            }

            return $conversation;
        });
    }

    /**
     * Close a conversation automatically or manually.
     */
    public function closeConversation(Conversation $conversation, ?User $closedBy = null): void
    {
        $conversation->update([
            'status' => 'closed',
            'closed_at' => now(),
            'closed_by' => $closedBy ? $closedBy->id : null,
        ]);
    }

    /**
     * Send a message to a conversation.
     */
    public function sendMessage(Conversation $conversation, User $sender, string $text, ?string $filePath = null, ?string $fileType = null): ChatMessage
    {
        if ($conversation->status !== 'open') {
            throw new \Exception('Cannot send messages to a closed conversation.');
        }

        // Verify sender is participant or admin
        $isParticipant = $conversation->participants()->where('user_id', $sender->id)->exists();
        if (!$isParticipant && !$sender->hasRole('super-admin') && !$sender->hasRole('admin')) {
            throw new \Exception('User is not a participant in this conversation.');
        }

        return ChatMessage::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $sender->id,
            'message_text' => $text,
            'file_path' => $filePath,
            'file_type' => $fileType,
            'is_read' => false,
        ]);
    }
}
