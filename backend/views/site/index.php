<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var int $productCount */
/** @var int $categoryCount */
/** @var int $brandCount */
/** @var array $orderStats */
/** @var common\models\Order[] $recentOrders */
/** @var common\models\ProductVariant[] $lowStockVariants */

use common\models\Order;
use yii\helpers\Html;

$this->title = 'Boshqaruv paneli';

$boxes = [
    ['count' => number_format($orderStats['revenueToday'], 0, '.', ' ') . " so'm", 'label' => 'Bugungi savdo', 'icon' => 'bi-cash-coin', 'bg' => 'text-bg-success', 'url' => ['/order/index']],
    ['count' => $orderStats['ordersToday'], 'label' => 'Bugungi buyurtmalar', 'icon' => 'bi-receipt', 'bg' => 'text-bg-primary', 'url' => ['/order/index']],
    ['count' => $productCount, 'label' => 'Mahsulotlar', 'icon' => 'bi-box-seam', 'bg' => 'text-bg-info', 'url' => ['/product/index']],
    ['count' => $categoryCount, 'label' => 'Kategoriyalar', 'icon' => 'bi-diagram-3', 'bg' => 'text-bg-warning', 'url' => ['/category/index']],
];
?>
<div class="site-index">

    <div class="row">
        <?php foreach ($boxes as $box): ?>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="small-box <?= $box['bg'] ?>">
                    <div class="inner">
                        <h3><?= $box['count'] ?></h3>
                        <p><?= Html::encode($box['label']) ?></p>
                    </div>
                    <i class="small-box-icon bi <?= $box['icon'] ?>"></i>
                    <?= Html::a('Ko\'rish <i class="bi bi-arrow-right-circle ms-1"></i>', $box['url'], [
                        'class' => 'small-box-footer',
                        'encode' => false,
                    ]) ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <strong>So'nggi buyurtmalar</strong>
                    <?= Html::a('Barchasi', ['/order/index'], ['class' => 'small']) ?>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped mb-0">
                        <thead>
                        <tr>
                            <th>Buyurtma</th>
                            <th>Mijoz</th>
                            <th>Summasi</th>
                            <th>Holati</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if ($recentOrders === []): ?>
                            <tr>
                                <td colspan="4" class="text-center text-body-secondary">Buyurtmalar mavjud emas.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recentOrders as $order): ?>
                                <tr>
                                    <td><?= Html::a(Html::encode($order->order_number), ['/order/view', 'id' => $order->id]) ?></td>
                                    <td><?= Html::encode($order->full_name) ?></td>
                                    <td><?= Html::encode(number_format((float) $order->total, 0, '.', ' ')) ?> so'm</td>
                                    <td><span class="badge <?= $order->getStatusBadgeClass() ?>"><?= Html::encode($order->getStatusLabel()) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card mb-4">
                <div class="card-header"><strong>Holatlar bo'yicha</strong></div>
                <ul class="list-group list-group-flush">
                    <?php foreach (Order::statusList() as $status): ?>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><?= Html::encode(Order::statusLabel($status)) ?></span>
                            <span class="badge <?= Order::statusBadgeClass($status) ?>"><?= $orderStats['statusBreakdown'][$status] ?? 0 ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="card">
                <div class="card-header"><strong>Ombor tugayotgan mahsulotlar</strong></div>
                <ul class="list-group list-group-flush">
                    <?php if ($lowStockVariants === []): ?>
                        <li class="list-group-item text-body-secondary small">Hozircha kam qolgan mahsulot yo'q.</li>
                    <?php else: ?>
                        <?php foreach ($lowStockVariants as $variant): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center small">
                                <?= Html::a(Html::encode($variant->product->name), ['/product/update', 'id' => $variant->product_id]) ?>
                                <span class="badge text-bg-danger"><?= $variant->stock_quantity ?> dona</span>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>

</div>
