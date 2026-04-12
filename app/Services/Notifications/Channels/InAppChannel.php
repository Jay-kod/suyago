<?php

namespace App\Services\Notifications\Channels;

use App\Models\User;
use App\Notifications\GenericInAppNotification;
use App\Services\Notifications\Contracts\NotificationChannelInterface;

class InAppChannel implements NotificationChannelInterface
{
    public function send(User $user, string $title, string $message, array $data = []): void
    {
        $user->notify(new GenericInAppNotification($title, $message, $data));
    }
}
