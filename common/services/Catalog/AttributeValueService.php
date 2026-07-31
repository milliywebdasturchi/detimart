<?php

declare(strict_types=1);

namespace common\services\Catalog;

use common\helpers\SlugHelper;
use common\models\AttributeValue;
use common\repositories\AttributeValueRepository;
use common\services\Service;

final class AttributeValueService extends Service
{
    public function __construct(
        private readonly AttributeValueRepository $attributeValueRepository,
        $config = [],
    ) {
        parent::__construct($config);
    }

    public function save(AttributeValue $attributeValue): bool
    {
        $this->ensureSlug($attributeValue);

        return $this->attributeValueRepository->save($attributeValue);
    }

    public function delete(AttributeValue $attributeValue): void
    {
        $this->attributeValueRepository->delete($attributeValue);
    }

    private function ensureSlug(AttributeValue $attributeValue): void
    {
        if (trim((string) $attributeValue->slug) !== '') {
            return;
        }

        $base = SlugHelper::generate((string) $attributeValue->value);
        $slug = $base;
        $suffix = 2;

        while (
            $this->attributeValueRepository->isSlugTaken(
                (int) $attributeValue->attribute_id,
                $slug,
                $attributeValue->getIsNewRecord() ? null : (int) $attributeValue->id,
            )
        ) {
            $slug = $base . '-' . $suffix;
            $suffix++;
        }

        $attributeValue->slug = $slug;
    }
}
