<?php

declare(strict_types=1);

namespace common\services\Catalog;

use common\helpers\SlugHelper;
use common\models\Brand;
use common\repositories\BrandRepository;
use common\services\Service;

final class BrandService extends Service
{
    public function __construct(
        private readonly BrandRepository $brandRepository,
        $config = [],
    ) {
        parent::__construct($config);
    }

    /**
     * Fills in a slug (if left blank) and persists the brand, leaving validation errors
     * on `$brand` for the caller to re-display when it returns `false`.
     */
    public function save(Brand $brand): bool
    {
        $this->ensureSlug($brand);

        return $this->brandRepository->save($brand);
    }

    public function delete(Brand $brand): void
    {
        $this->brandRepository->delete($brand);
    }

    private function ensureSlug(Brand $brand): void
    {
        if (trim((string) $brand->slug) !== '') {
            return;
        }

        $base = SlugHelper::generate((string) $brand->name);
        $slug = $base;
        $suffix = 2;

        while ($this->brandRepository->isSlugTaken($slug, $brand->getIsNewRecord() ? null : (int) $brand->id)) {
            $slug = $base . '-' . $suffix;
            $suffix++;
        }

        $brand->slug = $slug;
    }
}
