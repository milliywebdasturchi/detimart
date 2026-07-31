<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Order[] $orders */

use yii\helpers\Html;

$this->title = 'Buyurtmalarim';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="order-index">

    <?= $this->render('//layouts/_cabinetNav') ?>

    <h1 class="h3 mb-4"><?= Html::encode($this->title) ?></h1>

    <?php if ($orders === []): ?>
        <p class="text-body-secondary">Hozircha buyurtmalaringiz yo'q.</p>
    <?php else: ?>
        <div class="card">
            <div class="card-body p-0">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                    <tr>
                        <th>Buyurtma raqami</th>
                        <th>Sana</th>
                        <th>Summasi</th>
                        <th>Holati</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><?= Html::encode($order->order_number) ?></td>
                            <td><?= Yii::$app->formatter->asDatetime($order->created_at, 'php:d.m.Y H:i') ?></td>
                            <td><?= Html::encode(number_format((float) $order->total, 0, '.', ' ')) ?> so'm</td>
                            <td><span class="badge <?= $order->getStatusBadgeClass() ?>"><?= Html::encode($order->getStatusLabel()) ?></span></td>
                            <td class="text-end">
                                <?= Html::a('Ko\'rish', ['view', 'id' => $order->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

</div>
