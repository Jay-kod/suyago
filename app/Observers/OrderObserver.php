<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\Conversation;
use App\Services\Notifications\NotificationDispatcher;
use App\Services\Chat\ConversationService;

class OrderObserver
{
    public function created(Order $order): void
    {
        if ($order->status === 'pending' && $order->shop && $order->shop->vendor && $order->shop->vendor->user) {
            NotificationDispatcher::dispatch(
                $order->shop->vendor->user,
                'order_updates',
                'New Order Received!',
                'You have a new incoming order: #' . $order->reference,
                ['action_url' => '/vendor/orders']
            );
        }
    }

    public function updated(Order $order): void
    {
        if ($order->isDirty('status')) {
            // Notifications
            if ($order->customer) { 
                NotificationDispatcher::dispatch(
                    $order->customer,
                    'order_updates',
                    'Order Update',
                    'Your order #' . $order->reference . ' status changed to: ' . strtoupper($order->status),
                    ['action_url' => '/customer/orders/' . $order->id]
                );
            }

            if ($order->delivery && $order->delivery->rider && $order->delivery->rider->user && !in_array($order->status, ['pending', 'accepted'])) {
                NotificationDispatcher::dispatch(
                    $order->delivery->rider->user,
                    'order_updates',
                    'Task Update',
                    'Order #' . $order->reference . ' is now ' . strtoupper($order->status),
                    ['action_url' => '/rider/orders/active']
                );
            }

            // Chat Auto-Conversation Logic
            $chatService = app(ConversationService::class);
            
            // Auto open chat if status is picked up or rider assigned
            if (in_array($order->status, ['accepted_by_rider', 'in_transit'])) {
                $chatService->startDeliveryConversation($order);
            }

            // Auto close chat on terminal states
            if (in_array($order->status, ['delivered', 'cancelled', 'failed'])) {
               $conversation = Conversation::where('type', 'delivery')->where('reference_id', $order->id)->first();
               if ($conversation && $conversation->status === 'open') {
                   $chatService->closeConversation($conversation);
               }
            }
        }
    }
}
