<?php

declare(strict_types=1);

namespace common\services\Catalog;

use common\models\ProductVariant;
use common\repositories\ProductVariantRepository;
use common\services\Service;
use common\services\Warehouse\PriceHistoryService;
use common\services\Warehouse\StockMovementService;
use Yii;

final class ProductVariantService extends Service
{
    public function __construct(
        private readonly ProductVariantRepository $productVariantRepository,
        private readonly StockMovementService $stockMovementService,
        private readonly PriceHistoryService $priceHistoryService,
        $config = [],
    ) {
        parent::__construct($config);
    }

    /**
     * @param int[] $attributeValueIds
     */
    public function save(ProductVariant $variant, array $attributeValueIds, ?int $actorId): bool
    {
        if (!$variant->validate()) {
            return false;
        }

        $isNewRecord = $variant->isNewRecord;
        $oldPrice = $isNewRecord ? null : $variant->getOldAttribute('price');

        $transaction = Yii::$app->db->beginTransaction();

        try {
            if (!$variant->save(false)) {
                $transaction->rollBack();

                return false;
            }

            $this->syncAttributeValues($variant, $attributeValueIds);

            $transaction->commit();
        } catch (\Throwable $e) {
            $transaction->rollBack();

            throw $e;
        }

        if ($isNewRecord) {
            $this->stockMovementService->recordInitial($variant, $variant->stock_quantity, $actorId);
        } elseif ($oldPrice !== null) {
            $this->priceHistoryService->recordIfChanged($variant, (string) $oldPrice, $actorId);
        }

        return true;
    }

    public function delete(ProductVariant $variant): void
    {
        $this->productVariantRepository->delete($variant);
    }

    /**
     * @param int[] $attributeValueIds
     */
    private function syncAttributeValues(ProductVariant $variant, array $attributeValueIds): void
    {
        Yii::$app->db->createCommand()
            ->delete('{{%product_variant_value}}', ['product_variant_id' => $variant->id])
            ->execute();

        $attributeValueIds = array_unique(array_map('intval', $attributeValueIds));

        if ($attributeValueIds === []) {
            return;
        }

        $rows = array_map(
            static fn (int $attributeValueId): array => [$variant->id, $attributeValueId],
            $attributeValueIds,
        );

        Yii::$app->db->createCommand()
            ->batchInsert('{{%product_variant_value}}', ['product_variant_id', 'attribute_value_id'], $rows)
            ->execute();
    }
}
