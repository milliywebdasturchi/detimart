<?php

declare(strict_types=1);

namespace common\repositories;

use common\models\Order;

/**
 * @method Order|null findById(int $id)
 */
final class OrderRepository extends Repository
{
    protected function modelClass(): string
    {
        return Order::class;
    }

    public function findByNumber(string $orderNumber): ?Order
    {
        return Order::findOne(['order_number' => $orderNumber]);
    }

    public function findOwnById(int $id, int $userId): ?Order
    {
        return Order::findOne(['id' => $id, 'user_id' => $userId]);
    }

    /**
     * @return Order[]
     */
    public function findByUser(int $userId): array
    {
        return Order::find()
            ->where(['user_id' => $userId])
            ->orderBy(['id' => SORT_DESC])
            ->all();
    }

    /**
     * @return Order[]
     */
    public function findAllOrdered(?int $status = null): array
    {
        $query = Order::find()->with('user')->orderBy(['id' => SORT_DESC]);

        if ($status !== null) {
            $query->andWhere(['status' => $status]);
        }

        return $query->all();
    }
}
