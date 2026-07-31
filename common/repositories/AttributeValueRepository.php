<?php

declare(strict_types=1);

namespace common\repositories;

use common\models\AttributeValue;

/**
 * @method AttributeValue|null findById(int $id)
 */
final class AttributeValueRepository extends Repository
{
    protected function modelClass(): string
    {
        return AttributeValue::class;
    }

    public function isSlugTaken(int $attributeId, string $slug, ?int $excludeId = null): bool
    {
        $query = AttributeValue::find()->where(['attribute_id' => $attributeId, 'slug' => $slug]);

        if ($excludeId !== null) {
            $query->andWhere(['<>', 'id', $excludeId]);
        }

        return $query->exists();
    }
}
