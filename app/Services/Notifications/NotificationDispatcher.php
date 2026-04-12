<?php

namespace App\Services\Notifications;

use App\Models\NotificationPreference;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class NotificationDispatcher
{
    /**
     * Dispatch an abstract notification across multiple channels based on user preferences.
     *
     * @param User $user Target user object
     * @param string $notificationType Specific event type (e.g., 'order_updates', 'promotions', 'system_alerts')
     * @param string $title Short descriptor
     * @param string $message Descriptive payload
     * @param array $data Links, UUIDs, or extra contexts
     * @return void
     */
    public static function dispatch(User $user, string $notificationType, string $title, string $message, array $data = []): void
    {
        try {
            // Retrieve User Notification Preferences fallback to defaults based on app config
            $preference = NotificationPreference::where('user_id', $user->id)
                ->where('notification_type', $notificationType)
                ->first();

            // Default business rules assume crucial alerts are delivered
            // In a mature system, preferences logic handles fallbacks or forced deliveries
            $sendInApp = $preference ? $preference->in_app : true;
            $sendEmail = $preference ? $preference->email : true;
            $sendPush  = $preference ? clone $preference->in_app : true; // Push defaults mapping to In-App settings if no explicit column exists

            if ($sendInApp) {
                NotificationFactory::make(NotificationFactory::CHANNEL_IN_APP)->send($user, $title, $message, $data);
            }

            if ($sendEmail) {
                NotificationFactory::make(NotificationFactory::CHANNEL_EMAIL)->send($user, $title, $message, $data);
            }

            if ($sendPush) {
                NotificationFactory::make(NotificationFactory::CHANNEL_PUSH)->send($user, $title, $message, $data);
            }

            Log::info("NotificationDispatched: [{$notificationType}] dispatched to User ID {$user->id}");

        } catch (\Exception $e) {
            Log::error("NotificationDispatcher Failed: " . $e->getMessage(), [
                'user_id' => $user->id,
                'type' => $notificationType,
                'title' => $title
            ]);
        }
    }
}
