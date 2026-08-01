<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Cart $cart */
/** @var float $total */

use yii\helpers\Html;

$this->title = Yii::t('app', 'Savat');
$this->params['breadcrumbs'][] = $this->title;
$items = $cart->items;
?>
<div class="cart-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($items === []): ?>
        <p class="text-body-secondary"><?= Yii::t('app', 'Savat bo\'sh.') ?></p>
    <?php else: ?>
        <table class="table align-middle">
            <thead>
            <tr>
                <th><?= Yii::t('app', 'Mahsulot') ?></th>
                <th><?= Yii::t('app', 'Narx') ?></th>
                <th><?= Yii::t('app', 'Miqdor') ?></th>
                <th><?= Yii::t('app', 'Jami') ?></th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <?php $variant = $item->productVariant; ?>
                <tr>
                    <td>
                        <?= Html::encode($variant->product->name) ?>
                        <div class="small text-body-secondary">
                            <?php foreach ($variant->attributeValues as $value): ?>
                                <?= Html::encode($value->value) ?>&nbsp;
                            <?php endforeach; ?>
                        </div>
                    </td>
                    <td><?= Html::encode($item->price) ?> <?= Yii::t('app', 'so\'m') ?></td>
                    <td>
                        <?= Html::beginForm(['/cart/update'], 'post', ['class' => 'd-flex align-items-center gap-1']) ?>
                        <?= Html::hiddenInput('itemId', (string) $item->id) ?>
                        <?= Html::input('number', 'quantity', (string) $item->quantity, [
                            'class' => 'form-control form-control-sm',
                            'style' => 'width: 70px;',
                            'min' => 0,
                            'max' => $variant->stock_quantity,
                        ]) ?>
                        <?= Html::submitButton(Yii::t('app', 'Yangilash'), ['class' => 'btn btn-outline-secondary btn-sm']) ?>
                        <?= Html::endForm() ?>
                    </td>
                    <td><?= Html::encode(number_format($item->getLineTotal(), 2, '.', ' ')) ?> <?= Yii::t('app', 'so\'m') ?></td>
                    <td>
                        <?= Html::beginForm(['/cart/remove'], 'post') ?>
                        <?= Html::hiddenInput('itemId', (string) $item->id) ?>
                        <?= Html::submitButton(Yii::t('app', 'O\'chirish'), ['class' => 'btn btn-outline-danger btn-sm']) ?>
                        <?= Html::endForm() ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <div class="text-end mb-3">
            <span class="fw-bold fs-5"><?= Yii::t('app', 'Jami') ?>: <?= Html::encode(number_format($total, 2, '.', ' ')) ?> <?= Yii::t('app', 'so\'m') ?></span>
        </div>
        <div class="text-end">
            <?= Html::a(Yii::t('app', 'Buyurtma berish'), ['/checkout/index'], [
                'class' => 'btn btn-lg',
                'style' => 'background:var(--dm-pink);color:#fff;',
            ]) ?>
        </div>
    <?php endif; ?>

</div>
