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

    /**
     * @return Order[]
     */
    public function findRecent(int $limit): array
    {
        return Order::find()
            ->with('user')
            ->orderBy(['id' => SORT_DESC])
            ->limit($limit)
            ->all();
    }

    public function sumRevenueSince(int $timestamp): float
    {
        return (float) Order::find()
            ->where(['>=', 'created_at', $timestamp])
            ->andWhere(['not', ['status' => Order::STATUS_CANCELLED]])
            ->sum('total');
    }

    public function countCreatedSince(int $timestamp): int
    {
        return (int) Order::find()->where(['>=', 'created_at', $timestamp])->count();
    }

    /**
     * @return array<int, int> status => count
     */
    public function countByStatus(): array
    {
        $rows = Order::find()
            ->select(['status', 'total' => 'COUNT(*)'])
            ->groupBy('status')
            ->asArray()
            ->all();

        $counts = [];
        foreach ($rows as $row) {
            $counts[(int) $row['status']] = (int) $row['total'];
        }

        return $counts;
    }

    /**
     * @return Order[]
     */
    public function findBetween(int $from, int $to): array
    {
        return Order::find()
            ->where(['between', 'created_at', $from, $to])
            ->orderBy(['id' => SORT_DESC])
            ->all();
    }

    public function sumRevenueBetween(int $from, int $to): float
    {
        return (float) Order::find()
            ->where(['between', 'created_at', $from, $to])
            ->andWhere(['not', ['status' => Order::STATUS_CANCELLED]])
            ->sum('total');
    }

    public function countCreatedBetween(int $from, int $to): int
    {
        return (int) Order::find()->where(['between', 'created_at', $from, $to])->count();
    }

    /**
     * @return array<int, int> status => count
     */
    public function countByStatusBetween(int $from, int $to): array
    {
        $rows = Order::find()
            ->select(['status', 'total' => 'COUNT(*)'])
            ->where(['between', 'created_at', $from, $to])
            ->groupBy('status')
            ->asArray()
            ->all();

        $counts = [];
        foreach ($rows as $row) {
            $counts[(int) $row['status']] = (int) $row['total'];
        }

        return $counts;
    }
}
