<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Order[] $orders */
/** @var int|null $currentStatus */

use common\models\Order;
use yii\helpers\Html;

$this->title = Yii::t('app', 'Buyurtmalar');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="order-index">

    <div class="mb-3 d-flex flex-wrap gap-2">
        <?= Html::a(Yii::t('app', 'Barchasi'), ['index'], [
            'class' => 'btn btn-sm ' . ($currentStatus === null ? 'btn-primary' : 'btn-outline-secondary'),
        ]) ?>
        <?php foreach (Order::statusList() as $status): ?>
            <?= Html::a(Order::statusLabel($status), ['index', 'status' => $status], [
                'class' => 'btn btn-sm ' . ($currentStatus === $status ? 'btn-primary' : 'btn-outline-secondary'),
            ]) ?>
        <?php endforeach; ?>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead>
                <tr>
                    <th><?= Yii::t('app', 'Buyurtma raqami') ?></th>
                    <th><?= Yii::t('app', 'Mijoz') ?></th>
                    <th><?= Yii::t('app', 'Sana') ?></th>
                    <th><?= Yii::t('app', 'Summasi') ?></th>
                    <th><?= Yii::t('app', 'Holati') ?></th>
                    <th class="text-end"><?= Yii::t('app', 'Amallar') ?></th>
                </tr>
                </thead>
                <tbody>
                <?php if ($orders === []): ?>
                    <tr>
                        <td colspan="6" class="text-center text-body-secondary"><?= Yii::t('app', 'Buyurtmalar mavjud emas.') ?></td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><?= Html::encode($order->order_number) ?></td>
                            <td>
                                <?= Html::encode($order->full_name) ?>
                                <div class="small text-body-secondary"><?= Html::encode($order->phone) ?></div>
                            </td>
                            <td><?= Yii::$app->formatter->asDatetime($order->created_at, 'php:d.m.Y H:i') ?></td>
                            <td><?= Html::encode(number_format((float) $order->total, 0, '.', ' ')) ?> <?= Yii::t('app', 'so\'m') ?></td>
                            <td><span class="badge <?= $order->getStatusBadgeClass() ?>"><?= Html::encode($order->getStatusLabel()) ?></span></td>
                            <td class="text-end">
                                <?= Html::a(Yii::t('app', 'Ko\'rish'), ['view', 'id' => $order->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
