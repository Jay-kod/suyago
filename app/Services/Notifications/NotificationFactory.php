<?php

namespace App\Services\Notifications;

use App\Services\Notifications\Channels\EmailChannel;
use App\Services\Notifications\Channels\InAppChannel;
use App\Services\Notifications\Channels\PushChannel;
use App\Services\Notifications\Contracts\NotificationChannelInterface;
use InvalidArgumentException;

class NotificationFactory
{
    public const CHANNEL_EMAIL = 'email';
    public const CHANNEL_IN_APP = 'in_app';
    public const CHANNEL_PUSH = 'push';

    /**
     * Resolves the requested notification channel.
     * 
     * @param string $channelType
     * @return NotificationChannelInterface
     * 
     * @throws InvalidArgumentException
     */
    public static function make(string $channelType): NotificationChannelInterface
    {
        return match ($channelType) {
            self::CHANNEL_EMAIL => new EmailChannel(),
            self::CHANNEL_IN_APP => new InAppChannel(),
            self::CHANNEL_PUSH => new PushChannel(),
            default => throw new InvalidArgumentException("Invalid notification channel specified: {$channelType}"),
        };
    }
}
