<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use NotificationChannels\WebPush\WebPushMessage;
use NotificationChannels\WebPush\WebPushChannel;

class GenericPushNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $title;
    public $message;
    public $data;

    public function __construct(string $title, string $message, array $data = [])
    {
        $this->title = $title;
        $this->message = $message;
        $this->data = $data;
    }

    public function via($notifiable)
    {
        return [WebPushChannel::class];
    }

    public function toWebPush($notifiable, $notification)
    {
        $push = (new WebPushMessage)
            ->title($this->title)
            ->body($this->message)
            ->icon(asset('/icon.png'))
            ->data(['id' => $notification->id] + $this->data);

        if (isset($this->data['action_url']) && isset($this->data['action_text'])) {
            $push->action($this->data['action_text'], $this->data['action_url']);
        }

        return $push;
    }
}
