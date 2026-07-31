<?php

declare(strict_types=1);

namespace common\repositories;

use common\models\Product;

/**
 * @method Product|null findById(int $id)
 */
final class ProductRepository extends Repository
{
    protected function modelClass(): string
    {
        return Product::class;
    }

    public function findBySlug(string $slug): ?Product
    {
        return Product::findOne(['slug' => $slug]);
    }

    /**
     * @return Product[]
     */
    public function findAllOrdered(): array
    {
        return Product::find()
            ->with('brand')
            ->orderBy(['sort_order' => SORT_ASC, 'id' => SORT_DESC])
            ->all();
    }

    public function findWithDetails(int $id): ?Product
    {
        return Product::find()
            ->where(['id' => $id])
            ->with(['categories', 'images', 'variants.attributeValues'])
            ->one();
    }

    public function isSlugTaken(string $slug, ?int $excludeId = null): bool
    {
        $query = Product::find()->where(['slug' => $slug]);

        if ($excludeId !== null) {
            $query->andWhere(['<>', 'id', $excludeId]);
        }

        return $query->exists();
    }

    /**
     * @return Product[]
     */
    public function findLatestActive(int $limit): array
    {
        return Product::find()
            ->where(['status' => Product::STATUS_ACTIVE])
            ->with(['brand', 'images', 'variants'])
            ->orderBy(['id' => SORT_DESC])
            ->limit($limit)
            ->all();
    }

    /**
     * @return Product[]
     */
    public function findActiveByCategory(int $categoryId, int $limit, int $offset = 0): array
    {
        return Product::find()
            ->innerJoin('{{%product_category}}', '{{%product_category}}.product_id = {{%product}}.id')
            ->where([
                '{{%product_category}}.category_id' => $categoryId,
                '{{%product}}.status' => Product::STATUS_ACTIVE,
            ])
            ->with(['brand', 'images', 'variants'])
            ->orderBy(['{{%product}}.id' => SORT_DESC])
            ->limit($limit)
            ->offset($offset)
            ->all();
    }

    public function countActiveByCategory(int $categoryId): int
    {
        return (int) Product::find()
            ->innerJoin('{{%product_category}}', '{{%product_category}}.product_id = {{%product}}.id')
            ->where([
                '{{%product_category}}.category_id' => $categoryId,
                '{{%product}}.status' => Product::STATUS_ACTIVE,
            ])
            ->count();
    }

    /**
     * @return Product[]
     */
    public function search(string $term, int $limit = 24): array
    {
        return Product::find()
            ->where(['status' => Product::STATUS_ACTIVE])
            ->andWhere(['like', 'name', $term])
            ->with(['brand', 'images', 'variants'])
            ->orderBy(['id' => SORT_DESC])
            ->limit($limit)
            ->all();
    }
}
