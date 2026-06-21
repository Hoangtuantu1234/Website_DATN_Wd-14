<?php

namespace App\Notifications;

use App\Models\PushNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PushAnnouncementNotification extends Notification
{
    use Queueable;

    public function __construct(public PushNotification $pushNotification) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'announcement',
            'title' => $this->pushNotification->title,
            'message' => $this->pushNotification->body,
        ];
    }
}
