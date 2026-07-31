<?php

declare(strict_types=1);

namespace common\repositories;

use common\models\CompareItem;

/**
 * @method CompareItem|null findById(int $id)
 */
final class CompareRepository extends Repository
{
    protected function modelClass(): string
    {
        return CompareItem::class;
    }

    /**
     * @return CompareItem[]
     */
    public function findByUser(int $userId): array
    {
        return CompareItem::find()
            ->where(['user_id' => $userId])
            ->with('product')
            ->orderBy(['id' => SORT_ASC])
            ->all();
    }

    public function findOne(int $userId, int $productId): ?CompareItem
    {
        return CompareItem::findOne(['user_id' => $userId, 'product_id' => $productId]);
    }

    public function countByUser(int $userId): int
    {
        return (int) CompareItem::find()->where(['user_id' => $userId])->count();
    }

    /**
     * @return int[]
     */
    public function findProductIdsByUser(int $userId): array
    {
        return CompareItem::find()
            ->select('product_id')
            ->where(['user_id' => $userId])
            ->column();
    }
}
