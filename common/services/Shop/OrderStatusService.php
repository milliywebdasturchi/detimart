<?php

declare(strict_types=1);

namespace common\services\Shop;

use common\models\Notification;
use common\models\Order;
use common\models\OrderStatusHistory;
use common\models\ProductVariant;
use common\services\Customer\NotificationService;
use common\services\Service;
use common\services\Warehouse\StockMovementService;
use Yii;

final class OrderStatusService extends Service
{
    public function __construct(
        private readonly NotificationService $notificationService,
        private readonly StockMovementService $stockMovementService,
        $config = [],
    ) {
        parent::__construct($config);
    }

    public function changeStatus(Order $order, int $newStatus, ?string $comment, ?int $actorUserId): void
    {
        $previousStatus = $order->status;

        $transaction = Yii::$app->db->beginTransaction();

        try {
            $order->status = $newStatus;

            if (!$order->save(false, ['status', 'updated_at'])) {
                throw new \RuntimeException('Buyurtma holatini saqlab bo\'lmadi.');
            }

            $history = new OrderStatusHistory();
            $history->order_id = $order->id;
            $history->status = $newStatus;
            $history->comment = $comment !== '' ? $comment : null;
            $history->created_by = $actorUserId;
            $history->save(false);

            $becameCancelled = $newStatus === Order::STATUS_CANCELLED && $previousStatus !== Order::STATUS_CANCELLED;

            if ($becameCancelled) {
                $this->restockItems($order, $actorUserId);
            }

            $transaction->commit();
        } catch (\Throwable $e) {
            $transaction->rollBack();

            throw $e;
        }

        if ($newStatus !== $previousStatus) {
            $this->notificationService->notify(
                (int) $order->user_id,
                Notification::TYPE_ORDER,
                $order->order_number . ': ' . Order::statusLabel($newStatus),
                'Buyurtmangiz holati o\'zgardi: ' . Order::statusLabel($newStatus) . '.',
            );
        }
    }

    private function restockItems(Order $order, ?int $actorUserId): void
    {
        foreach ($order->items as $item) {
            if ($item->product_variant_id === null) {
                continue;
            }

            $variant = ProductVariant::findOne($item->product_variant_id);

            if ($variant === null) {
                continue;
            }

            $this->stockMovementService->recordCancellationRestock($variant, $item->quantity, (int) $order->id, $actorUserId);
        }
    }
}
