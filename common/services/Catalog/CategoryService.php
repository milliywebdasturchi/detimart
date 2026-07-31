<?php

declare(strict_types=1);

namespace common\services\Catalog;

use common\exceptions\DomainException;
use common\helpers\SlugHelper;
use common\models\Category;
use common\repositories\CategoryRepository;
use common\services\Service;

final class CategoryService extends Service
{
    public function __construct(
        private readonly CategoryRepository $categoryRepository,
        $config = [],
    ) {
        parent::__construct($config);
    }

    /**
     * Fills in a slug (if left blank) and persists the category, leaving validation errors
     * on `$category` for the caller to re-display when it returns `false`.
     */
    public function save(Category $category): bool
    {
        $this->ensureSlug($category);

        return $this->categoryRepository->save($category);
    }

    public function delete(Category $category): void
    {
        if ($this->categoryRepository->hasChildren((int) $category->id)) {
            throw new DomainException('Farzand kategoriyalari mavjud bo\'lgan kategoriyani o\'chirib bo\'lmaydi.');
        }

        $this->categoryRepository->delete($category);
    }

    private function ensureSlug(Category $category): void
    {
        if (trim((string) $category->slug) !== '') {
            return;
        }

        $base = SlugHelper::generate((string) $category->name);
        $slug = $base;
        $suffix = 2;

        while ($this->categoryRepository->isSlugTaken($slug, $category->getIsNewRecord() ? null : (int) $category->id)) {
            $slug = $base . '-' . $suffix;
            $suffix++;
        }

        $category->slug = $slug;
    }
}
