<?php

declare(strict_types=1);

namespace common\repositories;

use common\models\StockMovement;

/**
 * @method StockMovement|null findById(int $id)
 */
final class StockMovementRepository extends Repository
{
    protected function modelClass(): string
    {
        return StockMovement::class;
    }

    /**
     * @return StockMovement[]
     */
    public function findRecent(int $limit, int $offset, ?int $variantId = null): array
    {
        $query = StockMovement::find()
            ->with(['productVariant', 'productVariant.product', 'author'])
            ->orderBy(['id' => SORT_DESC])
            ->limit($limit)
            ->offset($offset);

        if ($variantId !== null) {
            $query->andWhere(['product_variant_id' => $variantId]);
        }

        return $query->all();
    }

    public function countAll(?int $variantId = null): int
    {
        $query = StockMovement::find();

        if ($variantId !== null) {
            $query->andWhere(['product_variant_id' => $variantId]);
        }

        return (int) $query->count();
    }
}
