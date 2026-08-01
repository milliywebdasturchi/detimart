<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Order $order */

use common\models\Order;
use common\models\Payment;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = Yii::t('app', 'Buyurtma') . ' ' . $order->order_number;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Buyurtmalar'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $order->order_number;

$deliveryLabel = $order->delivery_type === Order::DELIVERY_PICKUP ? Yii::t('app', 'Do\'kondan olib ketish') : Yii::t('app', 'Kuryer orqali yetkazib berish');
$paymentLabels = [
    Order::PAYMENT_CASH => Yii::t('app', 'Naqd pul'),
    Order::PAYMENT_CLICK => 'Click',
    Order::PAYMENT_PAYME => 'Payme',
    Order::PAYMENT_PAYNET => 'Paynet',
];
?>
<div class="order-view">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0"><?= Html::encode($this->title) ?></h1>
        <span class="badge fs-6 <?= $order->getStatusBadgeClass() ?>"><?= Html::encode($order->getStatusLabel()) ?></span>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card mb-4">
                <div class="card-header"><strong><?= Yii::t('app', 'Mahsulotlar') ?></strong></div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead>
                        <tr>
                            <th><?= Yii::t('app', 'Mahsulot') ?></th>
                            <th><?= Yii::t('app', 'Narx') ?></th>
                            <th><?= Yii::t('app', 'Miqdor') ?></th>
                            <th><?= Yii::t('app', 'Jami') ?></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($order->items as $item): ?>
                            <tr>
                                <td>
                                    <?= Html::encode($item->product_name) ?>
                                    <?php if ($item->variant_label !== null): ?>
                                        <div class="small text-body-secondary"><?= Html::encode($item->variant_label) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td><?= Html::encode(number_format((float) $item->price, 0, '.', ' ')) ?> <?= Yii::t('app', 'so\'m') ?></td>
                                <td><?= $item->quantity ?></td>
                                <td><?= Html::encode(number_format((float) $item->line_total, 0, '.', ' ')) ?> <?= Yii::t('app', 'so\'m') ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    <?php if ((float) $order->discount_amount > 0): ?>
                        <div class="d-flex justify-content-between small text-body-secondary mb-1">
                            <span><?= Yii::t('app', 'Mahsulotlar') ?></span>
                            <span><?= Html::encode(number_format((float) $order->items_total, 0, '.', ' ')) ?> <?= Yii::t('app', 'so\'m') ?></span>
                        </div>
                        <div class="d-flex justify-content-between small text-success mb-1">
                            <span><?= Yii::t('app', 'Chegirma') ?><?= $order->promo_code !== null ? ' (' . Html::encode($order->promo_code) . ')' : '' ?></span>
                            <span>-<?= Html::encode(number_format((float) $order->discount_amount, 0, '.', ' ')) ?> <?= Yii::t('app', 'so\'m') ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="d-flex justify-content-between fw-bold">
                        <span><?= Yii::t('app', 'Jami') ?></span>
                        <span><?= Html::encode(number_format((float) $order->total, 0, '.', ' ')) ?> <?= Yii::t('app', 'so\'m') ?></span>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><strong><?= Yii::t('app', 'Holatni o\'zgartirish') ?></strong></div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin(['action' => ['change-status', 'id' => $order->id]]); ?>
                    <div class="row g-2 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold"><?= Yii::t('app', 'Yangi holat') ?></label>
                            <select name="status" class="form-select">
                                <?php foreach (Order::statusList() as $status): ?>
                                    <option value="<?= $status ?>" <?= $status === $order->status ? 'selected' : '' ?>>
                                        <?= Html::encode(Order::statusLabel($status)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold"><?= Yii::t('app', 'Izoh (ixtiyoriy)') ?></label>
                            <input type="text" name="comment" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <?= Html::submitButton(Yii::t('app', 'Saqlash'), ['class' => 'btn btn-primary w-100']) ?>
                        </div>
                    </div>
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card mb-3">
                <div class="card-header"><strong><?= Yii::t('app', 'Mijoz va yetkazib berish') ?></strong></div>
                <div class="card-body small">
                    <p class="mb-1"><?= Html::encode($order->full_name) ?> · <?= Html::encode($order->phone) ?></p>
                    <p class="mb-1"><?= Html::encode($order->region) ?></p>
                    <p class="mb-1"><?= Html::encode($order->address_line) ?></p>
                    <p class="mb-1"><?= Yii::t('app', 'Usul') ?>: <?= Html::encode($deliveryLabel) ?></p>
                    <p class="mb-0"><?= Yii::t('app', 'To\'lov') ?>: <?= Html::encode($paymentLabels[$order->payment_method] ?? $order->payment_method) ?></p>
                    <?php if ($order->comment !== null && $order->comment !== ''): ?>
                        <p class="mb-0 mt-2"><?= Yii::t('app', 'Mijoz izohi') ?>: <?= Html::encode($order->comment) ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($order->payment_method !== Order::PAYMENT_CASH): ?>
                <div class="card mb-3">
                    <div class="card-header"><strong><?= Yii::t('app', 'To\'lov') ?></strong></div>
                    <div class="card-body p-0">
                        <?php if ($order->payments === []): ?>
                            <p class="text-body-secondary small p-3 mb-0"><?= Yii::t('app', 'Hali to\'lov urinishi bo\'lmagan.') ?></p>
                        <?php else: ?>
                            <table class="table table-sm mb-0">
                                <thead>
                                <tr>
                                    <th><?= Yii::t('app', 'Provayder') ?></th>
                                    <th><?= Yii::t('app', 'Holati') ?></th>
                                    <th><?= Yii::t('app', 'Tranzaksiya ID') ?></th>
                                    <th><?= Yii::t('app', 'Sana') ?></th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($order->payments as $payment): ?>
                                    <tr>
                                        <td class="text-uppercase"><?= Html::encode($payment->provider) ?></td>
                                        <td>
                                            <span class="badge <?= $payment->status === Payment::STATUS_PAID ? 'text-bg-success' : ($payment->status === Payment::STATUS_PENDING ? 'text-bg-warning' : 'text-bg-danger') ?>">
                                                <?= Html::encode($payment->getStatusLabel()) ?>
                                            </span>
                                        </td>
                                        <td><?= Html::encode($payment->provider_transaction_id ?? '—') ?></td>
                                        <td><?= Yii::$app->formatter->asDatetime($payment->created_at, 'php:d.m.Y H:i') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header"><strong><?= Yii::t('app', 'Holat tarixi') ?></strong></div>
                <ul class="list-group list-group-flush">
                    <?php foreach ($order->statusHistory as $entry): ?>
                        <li class="list-group-item small">
                            <div class="d-flex justify-content-between">
                                <span class="fw-semibold"><?= Html::encode(Order::statusLabel($entry->status)) ?></span>
                                <span class="text-body-secondary"><?= Yii::$app->formatter->asDatetime($entry->created_at, 'php:d.m.Y H:i') ?></span>
                            </div>
                            <?php if ($entry->comment !== null && $entry->comment !== ''): ?>
                                <div class="text-body-secondary"><?= Html::encode($entry->comment) ?></div>
                            <?php endif; ?>
                            <?php if ($entry->author !== null): ?>
                                <div class="text-body-secondary">— <?= Html::encode($entry->author->username ?? $entry->author->phone) ?></div>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>

</div>
