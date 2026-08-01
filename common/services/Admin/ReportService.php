<?php

declare(strict_types=1);

namespace common\services\Admin;

use common\models\Order;
use common\repositories\OrderItemRepository;
use common\repositories\OrderRepository;
use common\services\Service;

final class ReportService extends Service
{
    private const TOP_PRODUCTS_LIMIT = 10;

    public function __construct(
        private readonly OrderRepository $orderRepository,
        private readonly OrderItemRepository $orderItemRepository,
        $config = [],
    ) {
        parent::__construct($config);
    }

    /**
     * @return array{
     *     revenue: float,
     *     orderCount: int,
     *     averageOrderValue: float,
     *     statusBreakdown: array<int, int>,
     *     topProducts: array<int, array{product_name: string, quantity: int, revenue: float}>,
     * }
     */
    public function getSalesReport(int $from, int $to): array
    {
        $revenue = $this->orderRepository->sumRevenueBetween($from, $to);
        $orderCount = $this->orderRepository->countCreatedBetween($from, $to);

        return [
            'revenue' => $revenue,
            'orderCount' => $orderCount,
            'averageOrderValue' => $orderCount > 0 ? $revenue / $orderCount : 0.0,
            'statusBreakdown' => $this->orderRepository->countByStatusBetween($from, $to),
            'topProducts' => $this->orderItemRepository->findTopProducts($from, $to, self::TOP_PRODUCTS_LIMIT),
        ];
    }

    /**
     * @return Order[]
     */
    public function getOrdersBetween(int $from, int $to): array
    {
        return $this->orderRepository->findBetween($from, $to);
    }
}
