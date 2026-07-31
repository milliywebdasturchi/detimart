<?php

declare(strict_types=1);

namespace common\services\Customer;

use common\models\Notification;
use common\services\Service;

final class NotificationService extends Service
{
    public function notify(int $userId, string $type, string $title, string $message): void
    {
        $notification = new Notification();
        $notification->user_id = $userId;
        $notification->type = $type;
        $notification->title = $title;
        $notification->message = $message;
        $notification->created_at = time();
        $notification->save(false);
    }

    public function markRead(Notification $notification): void
    {
        if ($notification->is_read) {
            return;
        }

        $notification->is_read = true;
        $notification->save(false, ['is_read']);
    }

    public function markAllRead(int $userId): void
    {
        Notification::updateAll(['is_read' => true], ['user_id' => $userId, 'is_read' => false]);
    }
}
