<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\CompareItem[] $items */

use common\models\ProductVariant;
use yii\helpers\Html;

$this->title = Yii::t('app', 'Solishtirish');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="compare-index">

    <?= $this->render('//layouts/_cabinetNav') ?>

    <?php if ($items === []): ?>
        <p class="text-body-secondary"><?= Yii::t('app', 'Solishtirish uchun mahsulot tanlanmagan.') ?></p>
    <?php else: ?>
        <div class="d-flex justify-content-end mb-2">
            <?= Html::beginForm(['clear'], 'post') ?>
            <?= Html::submitButton(Yii::t('app', 'Ro\'yxatni tozalash'), ['class' => 'btn btn-sm btn-outline-secondary']) ?>
            <?= Html::endForm() ?>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <tbody>
                <tr>
                    <th style="width: 160px;"><?= Yii::t('app', 'Mahsulot') ?></th>
                    <?php foreach ($items as $item): ?>
                        <?php $product = $item->product; ?>
                        <td class="text-center" style="min-width: 200px;">
                            <?= Html::img($product->getMainImage() ?? '', ['class' => 'img-fluid mb-2', 'style' => 'max-height: 140px;']) ?>
                            <div>
                                <?= Html::a(Html::encode($product->name), ['/product/view', 'slug' => $product->slug]) ?>
                            </div>
                        </td>
                    <?php endforeach; ?>
                </tr>
                <tr>
                    <th><?= Yii::t('app', 'Brend') ?></th>
                    <?php foreach ($items as $item): ?>
                        <td class="text-center"><?= Html::encode($item->product->brand->name ?? '—') ?></td>
                    <?php endforeach; ?>
                </tr>
                <tr>
                    <th><?= Yii::t('app', 'Narxi') ?></th>
                    <?php foreach ($items as $item): ?>
                        <td class="text-center">
                            <?php $minPrice = $item->product->getMinPrice(); ?>
                            <?= $minPrice !== null ? Html::encode(number_format((float) $minPrice, 0, '.', ' ')) . ' ' . Yii::t('app', 'so\'m') : Yii::t('app', 'Mavjud emas') ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
                <tr>
                    <th><?= Yii::t('app', 'Xususiyatlari') ?></th>
                    <?php foreach ($items as $item): ?>
                        <td class="text-center">
                            <?php
                            $values = [];
                            foreach ($item->product->variants as $variant) {
                                if ($variant->status !== ProductVariant::STATUS_ACTIVE) {
                                    continue;
                                }
                                foreach ($variant->attributeValues as $value) {
                                    $values[$value->value] = $value->value;
                                }
                            }
                            ?>
                            <?php foreach ($values as $value): ?>
                                <span class="badge text-bg-light border me-1 mb-1"><?= Html::encode($value) ?></span>
                            <?php endforeach; ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
                <tr>
                    <th></th>
                    <?php foreach ($items as $item): ?>
                        <td class="text-center">
                            <?= Html::beginForm(['/compare/toggle'], 'post') ?>
                            <?= Html::hiddenInput('productId', (string) $item->product_id) ?>
                            <?= Html::submitButton(Yii::t('app', 'Olib tashlash'), ['class' => 'btn btn-sm btn-outline-danger']) ?>
                            <?= Html::endForm() ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

</div>
