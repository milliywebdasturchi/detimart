<?php

declare(strict_types=1);

namespace common\repositories;

use common\models\Review;

/**
 * @method Review|null findById(int $id)
 */
final class ReviewRepository extends Repository
{
    protected function modelClass(): string
    {
        return Review::class;
    }

    /**
     * @return Review[]
     */
    public function findApprovedByProduct(int $productId): array
    {
        return Review::find()
            ->with('user')
            ->where(['product_id' => $productId, 'status' => Review::STATUS_APPROVED])
            ->orderBy(['id' => SORT_DESC])
            ->all();
    }

    public function findByUserAndProduct(int $userId, int $productId): ?Review
    {
        return Review::findOne(['user_id' => $userId, 'product_id' => $productId]);
    }

    public function averageRatingByProduct(int $productId): ?float
    {
        $average = Review::find()
            ->where(['product_id' => $productId, 'status' => Review::STATUS_APPROVED])
            ->average('rating');

        return $average !== null ? (float) $average : null;
    }

    public function countApprovedByProduct(int $productId): int
    {
        return (int) Review::find()->where(['product_id' => $productId, 'status' => Review::STATUS_APPROVED])->count();
    }

    /**
     * @return Review[]
     */
    public function findAllOrdered(?int $status, int $limit, int $offset): array
    {
        $query = Review::find()->with(['product', 'user'])->orderBy(['id' => SORT_DESC]);

        if ($status !== null) {
            $query->andWhere(['status' => $status]);
        }

        return $query->limit($limit)->offset($offset)->all();
    }

    public function countAll(?int $status): int
    {
        $query = Review::find();

        if ($status !== null) {
            $query->andWhere(['status' => $status]);
        }

        return (int) $query->count();
    }
}
