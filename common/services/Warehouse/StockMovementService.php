<?php

declare(strict_types=1);

namespace common\services\Warehouse;

use common\exceptions\DomainException;
use common\models\ProductVariant;
use common\models\StockMovement;
use common\services\Service;
use Yii;

/**
 * The only place stock_quantity is allowed to change. Every change — kirim, chiqim, sale,
 * cancellation restock, import — goes through {@see move()} so the mandatory warehouse
 * history is always complete.
 */
final class StockMovementService extends Service
{
    public function manualIn(ProductVariant $variant, int $quantity, string $reason, ?string $comment, ?int $actorId): void
    {
        $this->move($variant, StockMovement::TYPE_IN, $quantity, $reason, $comment, $actorId);
    }

    public function manualOut(ProductVariant $variant, int $quantity, string $reason, ?string $comment, ?int $actorId): void
    {
        $this->move($variant, StockMovement::TYPE_OUT, $quantity, $reason, $comment, $actorId);
    }

    public function recordSale(ProductVariant $variant, int $quantity, int $orderId): void
    {
        $this->move(
            $variant,
            StockMovement::TYPE_OUT,
            $quantity,
            StockMovement::REASON_SALE,
            null,
            null,
            'order',
            $orderId,
        );
    }

    public function recordCancellationRestock(ProductVariant $variant, int $quantity, int $orderId, ?int $actorId): void
    {
        $this->move(
            $variant,
            StockMovement::TYPE_IN,
            $quantity,
            StockMovement::REASON_ORDER_CANCELLED,
            null,
            $actorId,
            'order',
            $orderId,
        );
    }

    /**
     * Records the opening balance set when a variant is first created. The row is written
     * for history's sake only — stock_quantity was already persisted by the variant save.
     */
    public function recordInitial(ProductVariant $variant, int $quantity, ?int $actorId): void
    {
        if ($quantity <= 0) {
            return;
        }

        $this->log($variant, StockMovement::TYPE_IN, StockMovement::REASON_INITIAL, $quantity, $quantity, null, null, null, $actorId);
    }

    public function move(
        ProductVariant $variant,
        string $type,
        int $quantity,
        string $reason,
        ?string $comment,
        ?int $actorId,
        ?string $referenceType = null,
        ?int $referenceId = null,
    ): void {
        if ($quantity <= 0) {
            throw new DomainException(Yii::t('app', 'Miqdor musbat son bo\'lishi kerak.'));
        }

        if ($type === StockMovement::TYPE_OUT && $variant->stock_quantity < $quantity) {
            throw new DomainException(Yii::t('app', '"{name}" uchun omborda yetarli mahsulot yo\'q. Mavjud: {qty} dona.', [
                'name' => $variant->product->name,
                'qty' => $variant->stock_quantity,
            ]));
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            $delta = $type === StockMovement::TYPE_IN ? $quantity : -$quantity;
            $variant->updateCounters(['stock_quantity' => $delta]);

            $this->log(
                $variant,
                $type,
                $reason,
                $quantity,
                $variant->stock_quantity,
                $referenceType,
                $referenceId,
                $comment,
                $actorId,
            );

            $transaction->commit();
        } catch (\Throwable $e) {
            $transaction->rollBack();

            throw $e;
        }
    }

    private function log(
        ProductVariant $variant,
        string $type,
        string $reason,
        int $quantity,
        int $balanceAfter,
        ?string $referenceType,
        ?int $referenceId,
        ?string $comment,
        ?int $actorId,
    ): void {
        $movement = new StockMovement();
        $movement->product_variant_id = $variant->id;
        $movement->type = $type;
        $movement->reason = $reason;
        $movement->quantity = $quantity;
        $movement->balance_after = $balanceAfter;
        $movement->reference_type = $referenceType;
        $movement->reference_id = $referenceId;
        $movement->comment = $comment !== null && $comment !== '' ? $comment : null;
        $movement->created_by = $actorId;
        $movement->created_at = time();
        $movement->save(false);
    }
}
