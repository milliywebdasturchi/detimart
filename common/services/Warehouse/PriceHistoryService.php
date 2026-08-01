<?php

declare(strict_types=1);

namespace common\services\Warehouse;

use common\models\PriceHistory;
use common\models\ProductVariant;
use common\services\Service;

final class PriceHistoryService extends Service
{
    public function recordIfChanged(ProductVariant $variant, string $oldPrice, ?int $actorId): void
    {
        $newPrice = $variant->price;

        if ((float) $oldPrice === (float) $newPrice) {
            return;
        }

        $entry = new PriceHistory();
        $entry->product_variant_id = $variant->id;
        $entry->old_price = $oldPrice;
        $entry->new_price = $newPrice;
        $entry->created_by = $actorId;
        $entry->created_at = time();
        $entry->save(false);
    }
}
