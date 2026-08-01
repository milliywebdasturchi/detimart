<?php

declare(strict_types=1);

namespace common\repositories;

use common\models\ProductVariant;

/**
 * @method ProductVariant|null findById(int $id)
 */
final class ProductVariantRepository extends Repository
{
    protected function modelClass(): string
    {
        return ProductVariant::class;
    }

    /**
     * @return ProductVariant[]
     */
    public function findByProduct(int $productId): array
    {
        return ProductVariant::find()
            ->where(['product_id' => $productId])
            ->with('attributeValues')
            ->orderBy(['id' => SORT_ASC])
            ->all();
    }

    public function isSkuTaken(string $sku, ?int $excludeId = null): bool
    {
        $query = ProductVariant::find()->where(['sku' => $sku]);

        if ($excludeId !== null) {
            $query->andWhere(['<>', 'id', $excludeId]);
        }

        return $query->exists();
    }

    /**
     * @return ProductVariant[]
     */
    public function findAllWithProduct(): array
    {
        return ProductVariant::find()
            ->with('product')
            ->orderBy(['product_id' => SORT_ASC, 'id' => SORT_ASC])
            ->all();
    }

    /**
     * @return ProductVariant[]
     */
    public function findLowStock(int $threshold, int $limit): array
    {
        return ProductVariant::find()
            ->with('product')
            ->where(['status' => ProductVariant::STATUS_ACTIVE])
            ->andWhere(['<=', 'stock_quantity', $threshold])
            ->orderBy(['stock_quantity' => SORT_ASC])
            ->limit($limit)
            ->all();
    }
}
