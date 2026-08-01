<?php

declare(strict_types=1);

namespace common\repositories;

use common\models\PriceHistory;

/**
 * @method PriceHistory|null findById(int $id)
 */
final class PriceHistoryRepository extends Repository
{
    protected function modelClass(): string
    {
        return PriceHistory::class;
    }

    /**
     * @return PriceHistory[]
     */
    public function findByVariant(int $variantId): array
    {
        return PriceHistory::find()
            ->with('author')
            ->where(['product_variant_id' => $variantId])
            ->orderBy(['id' => SORT_DESC])
            ->all();
    }
}
