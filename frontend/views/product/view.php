<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Product $product */

use common\models\ProductVariant;
use yii\helpers\Html;

$this->title = $product->seo_title ?: $product->name;
$this->params['meta_description'] = $product->seo_description;
$this->params['meta_keywords'] = $product->seo_keywords;
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-view">

    <div class="row">
        <div class="col-md-6">
            <?php if ($product->images !== []): ?>
                <div class="row g-2 mb-3">
                    <?php foreach ($product->images as $image): ?>
                        <div class="col-4">
                            <?= Html::img($image->path, ['class' => 'img-fluid rounded border', 'alt' => Html::encode($product->name)]) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <h1><?= Html::encode($product->name) ?></h1>
            <?php if ($product->brand !== null): ?>
                <p class="text-body-secondary"><?= Html::encode($product->brand->name) ?></p>
            <?php endif; ?>

            <div class="mb-3"><?= $product->description ?></div>

            <h5>Variantlar</h5>
            <?php if ($product->variants === []): ?>
                <p class="text-body-secondary">Hozircha variantlar mavjud emas.</p>
            <?php else: ?>
                <?php foreach ($product->variants as $variant): ?>
                    <?php if ($variant->status !== ProductVariant::STATUS_ACTIVE) {
                        continue;
                    } ?>
                    <div class="card mb-2">
                        <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div>
                                <?php foreach ($variant->attributeValues as $value): ?>
                                    <span class="badge text-bg-light border me-1"><?= Html::encode($value->value) ?></span>
                                <?php endforeach; ?>
                                <div class="fw-bold mt-1"><?= Html::encode($variant->price) ?> so'm</div>
                                <div class="small text-body-secondary">
                                    <?= $variant->stock_quantity > 0
                                        ? $variant->stock_quantity . ' dona omborda'
                                        : 'Omborda yo\'q' ?>
                                </div>
                            </div>
                            <?php if ($variant->stock_quantity > 0): ?>
                                <?= Html::beginForm(['/cart/add'], 'post', ['class' => 'd-flex align-items-center gap-2']) ?>
                                <?= Html::hiddenInput('variantId', (string) $variant->id) ?>
                                <?= Html::input('number', 'quantity', '1', [
                                    'class' => 'form-control form-control-sm',
                                    'style' => 'width: 70px;',
                                    'min' => 1,
                                    'max' => $variant->stock_quantity,
                                ]) ?>
                                <?= Html::submitButton('Savatga qo\'shish', ['class' => 'btn btn-primary btn-sm']) ?>
                                <?= Html::endForm() ?>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

</div>
