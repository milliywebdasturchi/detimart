<?php

declare(strict_types=1);

namespace common\repositories;

use common\models\WishlistItem;

/**
 * @method WishlistItem|null findById(int $id)
 */
final class WishlistRepository extends Repository
{
    protected function modelClass(): string
    {
        return WishlistItem::class;
    }

    /**
     * @return WishlistItem[]
     */
    public function findByUser(int $userId): array
    {
        return WishlistItem::find()
            ->where(['user_id' => $userId])
            ->with('product')
            ->orderBy(['id' => SORT_DESC])
            ->all();
    }

    public function findOne(int $userId, int $productId): ?WishlistItem
    {
        return WishlistItem::findOne(['user_id' => $userId, 'product_id' => $productId]);
    }

    /**
     * @return int[]
     */
    public function findProductIdsByUser(int $userId): array
    {
        return WishlistItem::find()
            ->select('product_id')
            ->where(['user_id' => $userId])
            ->column();
    }
}
