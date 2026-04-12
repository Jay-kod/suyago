<?php

namespace App\Services\Notifications\Contracts;

use App\Models\User;

interface NotificationChannelInterface
{
    /**
     * Send a notification to the specified user.
     *
     * @param User $user
     * @param string $title
     * @param string $message
     * @param array $data Additional context or action URLs
     * @return void
     */
    public function send(User $user, string $title, string $message, array $data = []): void;
}
