<?php

declare(strict_types=1);

namespace common\repositories;

use common\models\Order;
use common\models\OrderItem;
use common\models\ProductVariant;

/**
 * @method OrderItem|null findById(int $id)
 */
final class OrderItemRepository extends Repository
{
    protected function modelClass(): string
    {
        return OrderItem::class;
    }

    /**
     * Best-selling products (by quantity) among non-cancelled orders in the given range.
     *
     * @return array<int, array{product_name: string, quantity: int, revenue: float}>
     */
    public function findTopProducts(int $from, int $to, int $limit): array
    {
        $rows = OrderItem::find()
            ->alias('oi')
            ->select([
                'product_name' => 'oi.product_name',
                'quantity' => 'SUM(oi.quantity)',
                'revenue' => 'SUM(oi.line_total)',
            ])
            ->innerJoin(Order::tableName() . ' o', 'o.id = oi.order_id')
            ->where(['between', 'o.created_at', $from, $to])
            ->andWhere(['not', ['o.status' => Order::STATUS_CANCELLED]])
            ->groupBy('oi.product_name')
            ->orderBy(['quantity' => SORT_DESC])
            ->limit($limit)
            ->asArray()
            ->all();

        return array_map(static fn (array $row): array => [
            'product_name' => (string) $row['product_name'],
            'quantity' => (int) $row['quantity'],
            'revenue' => (float) $row['revenue'],
        ], $rows);
    }

    /**
     * A delivered/non-cancelled order placed by this user once contained this product —
     * used to mark a review as a verified purchase and to find the order to link it to.
     */
    public function findPurchaseOrderId(int $userId, int $productId): ?int
    {
        $orderId = OrderItem::find()
            ->alias('oi')
            ->select('oi.order_id')
            ->innerJoin(Order::tableName() . ' o', 'o.id = oi.order_id')
            ->innerJoin(ProductVariant::tableName() . ' pv', 'pv.id = oi.product_variant_id')
            ->where(['o.user_id' => $userId, 'pv.product_id' => $productId])
            ->andWhere(['not', ['o.status' => Order::STATUS_CANCELLED]])
            ->orderBy(['o.id' => SORT_DESC])
            ->scalar();

        return $orderId !== false ? (int) $orderId : null;
    }
}
