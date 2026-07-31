<?php

declare(strict_types=1);

namespace common\repositories;

use common\models\Category;

/**
 * @method Category|null findById(int $id)
 */
final class CategoryRepository extends Repository
{
    protected function modelClass(): string
    {
        return Category::class;
    }

    public function findBySlug(string $slug): ?Category
    {
        return Category::findOne(['slug' => $slug]);
    }

    /**
     * @return Category[]
     */
    public function findChildren(?int $parentId): array
    {
        return Category::find()
            ->where(['parent_id' => $parentId])
            ->orderBy(['sort_order' => SORT_ASC, 'id' => SORT_ASC])
            ->all();
    }

    /**
     * Top-level, storefront-visible categories.
     *
     * @return Category[]
     */
    public function findActiveRoots(): array
    {
        return Category::find()
            ->where(['parent_id' => null, 'status' => Category::STATUS_ACTIVE])
            ->orderBy(['sort_order' => SORT_ASC, 'id' => SORT_ASC])
            ->all();
    }

    /**
     * The full tree, flat and ordered so that every node appears after its parent.
     *
     * @return Category[]
     */
    public function findTree(): array
    {
        return Category::find()
            ->orderBy(['parent_id' => SORT_ASC, 'sort_order' => SORT_ASC, 'id' => SORT_ASC])
            ->all();
    }

    public function hasChildren(int $id): bool
    {
        return Category::find()->where(['parent_id' => $id])->exists();
    }

    public function isSlugTaken(string $slug, ?int $excludeId = null): bool
    {
        $query = Category::find()->where(['slug' => $slug]);

        if ($excludeId !== null) {
            $query->andWhere(['<>', 'id', $excludeId]);
        }

        return $query->exists();
    }
}
