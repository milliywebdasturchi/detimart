<?php

declare(strict_types=1);

namespace common\services\Catalog;

use common\helpers\SlugHelper;
use common\models\Product;
use common\models\ProductImage;
use common\repositories\ProductRepository;
use common\services\Service;
use Yii;

final class ProductService extends Service
{
    public function __construct(
        private readonly ProductRepository $productRepository,
        $config = [],
    ) {
        parent::__construct($config);
    }

    /**
     * Persists the product together with its category links and image gallery.
     *
     * @param int[] $categoryIds
     * @param string[] $imagePaths ordered list of image paths/URLs
     */
    public function save(Product $product, array $categoryIds, array $imagePaths): bool
    {
        $this->ensureSlug($product);

        if (!$product->validate()) {
            return false;
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            if (!$product->save(false)) {
                $transaction->rollBack();

                return false;
            }

            $this->syncCategories($product, $categoryIds);
            $this->syncImages($product, $imagePaths);

            $transaction->commit();
        } catch (\Throwable $e) {
            $transaction->rollBack();

            throw $e;
        }

        return true;
    }

    public function delete(Product $product): void
    {
        $this->productRepository->delete($product);
    }

    /**
     * @param int[] $categoryIds
     */
    private function syncCategories(Product $product, array $categoryIds): void
    {
        Yii::$app->db->createCommand()
            ->delete('{{%product_category}}', ['product_id' => $product->id])
            ->execute();

        $categoryIds = array_unique(array_map('intval', $categoryIds));

        if ($categoryIds === []) {
            return;
        }

        $rows = array_map(static fn (int $categoryId): array => [$product->id, $categoryId], $categoryIds);

        Yii::$app->db->createCommand()
            ->batchInsert('{{%product_category}}', ['product_id', 'category_id'], $rows)
            ->execute();
    }

    /**
     * @param string[] $imagePaths
     */
    private function syncImages(Product $product, array $imagePaths): void
    {
        ProductImage::deleteAll(['product_id' => $product->id]);

        foreach (array_values($imagePaths) as $index => $path) {
            $path = trim($path);

            if ($path === '') {
                continue;
            }

            $image = new ProductImage();
            $image->product_id = $product->id;
            $image->path = $path;
            $image->sort_order = $index;
            $image->save(false);
        }
    }

    private function ensureSlug(Product $product): void
    {
        if (trim((string) $product->slug) !== '') {
            return;
        }

        $base = SlugHelper::generate((string) $product->name);
        $slug = $base;
        $suffix = 2;

        while ($this->productRepository->isSlugTaken($slug, $product->getIsNewRecord() ? null : (int) $product->id)) {
            $slug = $base . '-' . $suffix;
            $suffix++;
        }

        $product->slug = $slug;
    }
}
