<?php

namespace App\Services\Notifications\Channels;

use App\Models\User;
use App\Notifications\GenericPushNotification;
use App\Services\Notifications\Contracts\NotificationChannelInterface;

class PushChannel implements NotificationChannelInterface
{
    public function send(User $user, string $title, string $message, array $data = []): void
    {
        // Guard check for webpush trait capability on user instance
        if (method_construct($user, 'pushSubscriptions') && $user->pushSubscriptions()->count() > 0) {
            $user->notify(new GenericPushNotification($title, $message, $data));
        }
    }
}
