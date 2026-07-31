<?php

declare(strict_types=1);

namespace common\repositories;

use common\models\Brand;

/**
 * @method Brand|null findById(int $id)
 */
final class BrandRepository extends Repository
{
    protected function modelClass(): string
    {
        return Brand::class;
    }

    public function findBySlug(string $slug): ?Brand
    {
        return Brand::findOne(['slug' => $slug]);
    }

    /**
     * @return Brand[]
     */
    public function findAllOrdered(): array
    {
        return Brand::find()
            ->orderBy(['sort_order' => SORT_ASC, 'name' => SORT_ASC])
            ->all();
    }

    public function isSlugTaken(string $slug, ?int $excludeId = null): bool
    {
        $query = Brand::find()->where(['slug' => $slug]);

        if ($excludeId !== null) {
            $query->andWhere(['<>', 'id', $excludeId]);
        }

        return $query->exists();
    }
}
