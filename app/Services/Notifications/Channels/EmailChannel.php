<?php

namespace App\Services\Notifications\Channels;

use App\Models\User;
use App\Notifications\GenericEmailNotification;
use App\Services\Notifications\Contracts\NotificationChannelInterface;

class EmailChannel implements NotificationChannelInterface
{
    public function send(User $user, string $title, string $message, array $data = []): void
    {
        // Don't send to users without valid email setup
        if (empty($user->email)) {
            return;
        }

        $user->notify(new GenericEmailNotification($title, $message, $data));
    }
}
