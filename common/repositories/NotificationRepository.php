<?php

declare(strict_types=1);

namespace common\repositories;

use common\models\Notification;

/**
 * @method Notification|null findById(int $id)
 */
final class NotificationRepository extends Repository
{
    protected function modelClass(): string
    {
        return Notification::class;
    }

    /**
     * @return Notification[]
     */
    public function findByUser(int $userId, int $limit = 20): array
    {
        return Notification::find()
            ->where(['user_id' => $userId])
            ->orderBy(['id' => SORT_DESC])
            ->limit($limit)
            ->all();
    }

    public function countUnreadByUser(int $userId): int
    {
        return (int) Notification::find()->where(['user_id' => $userId, 'is_read' => false])->count();
    }

    public function findOwnById(int $id, int $userId): ?Notification
    {
        return Notification::findOne(['id' => $id, 'user_id' => $userId]);
    }
}
