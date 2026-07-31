<?php

declare(strict_types=1);

/** @var common\models\Product $product */

use yii\helpers\Html;
use yii\helpers\Url;

$minPrice = $product->getMinPrice();
$image = $product->getMainImage();
$url = ['/product/view', 'slug' => $product->slug];
?>
<div class="product-card">
    <a href="<?= Url::to($url) ?>" class="product-card-image">
        <?php if ($image !== null): ?>
            <img src="<?= Html::encode($image) ?>" alt="<?= Html::encode($product->name) ?>">
        <?php else: ?>
            <i class="bi bi-image"></i>
        <?php endif; ?>
    </a>
    <div class="product-card-body">
        <?php if ($product->brand !== null): ?>
            <div class="product-card-brand"><?= Html::encode($product->brand->name) ?></div>
        <?php endif; ?>
        <?= Html::a(Html::encode($product->name), $url, ['class' => 'product-card-name']) ?>
        <div class="product-card-price">
            <?php if ($minPrice !== null): ?>
                <?= Html::encode(number_format((float) $minPrice, 0, '.', ' ')) ?> so'm
            <?php else: ?>
                <span class="text-body-secondary small fw-normal">Mavjud emas</span>
            <?php endif; ?>
        </div>
    </div>
</div>
