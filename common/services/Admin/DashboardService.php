<?php

declare(strict_types=1);

namespace common\services\Admin;

use common\models\Order;
use common\models\ProductVariant;
use common\repositories\OrderRepository;
use common\repositories\ProductVariantRepository;
use common\services\Service;

final class DashboardService extends Service
{
    private const LOW_STOCK_THRESHOLD = 5;

    public function __construct(
        private readonly OrderRepository $orderRepository,
        private readonly ProductVariantRepository $productVariantRepository,
        $config = [],
    ) {
        parent::__construct($config);
    }

    /**
     * @return array{
     *     revenueToday: float,
     *     revenueThisMonth: float,
     *     ordersToday: int,
     *     statusBreakdown: array<int, int>,
     * }
     */
    public function getOrderStats(): array
    {
        $startOfToday = strtotime('today');
        $startOfMonth = strtotime('first day of this month midnight');

        return [
            'revenueToday' => $this->orderRepository->sumRevenueSince($startOfToday),
            'revenueThisMonth' => $this->orderRepository->sumRevenueSince($startOfMonth),
            'ordersToday' => $this->orderRepository->countCreatedSince($startOfToday),
            'statusBreakdown' => $this->orderRepository->countByStatus(),
        ];
    }

    /**
     * @return Order[]
     */
    public function getRecentOrders(int $limit = 5): array
    {
        return $this->orderRepository->findRecent($limit);
    }

    /**
     * @return ProductVariant[]
     */
    public function getLowStockVariants(int $limit = 5): array
    {
        return $this->productVariantRepository->findLowStock(self::LOW_STOCK_THRESHOLD, $limit);
    }
}
