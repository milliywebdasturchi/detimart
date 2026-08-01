<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\ProductVariant $model */
/** @var common\models\Product $product */
/** @var common\models\Attribute[] $attributes */
/** @var int[] $selectedValueIds */
/** @var common\models\PriceHistory[] $priceHistory */

use yii\helpers\Html;

$this->title = 'Variantni tahrirlash: ' . $product->name;
$this->params['breadcrumbs'][] = ['label' => 'Mahsulotlar', 'url' => ['/product/index']];
$this->params['breadcrumbs'][] = ['label' => $product->name, 'url' => ['/product/update', 'id' => $product->id]];
$this->params['breadcrumbs'][] = 'Variantni tahrirlash';
?>
<div class="product-variant-update">

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body">
                    <?= $this->render('_form', [
                        'model' => $model,
                        'product' => $product,
                        'attributes' => $attributes,
                        'selectedValueIds' => $selectedValueIds,
                    ]) ?>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card">
                <div class="card-header"><strong>Narx tarixi</strong></div>
                <ul class="list-group list-group-flush">
                    <?php if ($priceHistory === []): ?>
                        <li class="list-group-item text-body-secondary small">Narx hali o'zgartirilmagan.</li>
                    <?php else: ?>
                        <?php foreach ($priceHistory as $entry): ?>
                            <li class="list-group-item small">
                                <div class="d-flex justify-content-between">
                                    <span>
                                        <?= Html::encode(number_format((float) $entry->old_price, 0, '.', ' ')) ?> &rarr;
                                        <strong><?= Html::encode(number_format((float) $entry->new_price, 0, '.', ' ')) ?></strong> so'm
                                    </span>
                                    <span class="text-body-secondary"><?= Yii::$app->formatter->asDatetime($entry->created_at, 'php:d.m.Y H:i') ?></span>
                                </div>
                                <?php if ($entry->author !== null): ?>
                                    <div class="text-body-secondary">— <?= Html::encode($entry->author->username ?? $entry->author->phone) ?></div>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>

</div>
