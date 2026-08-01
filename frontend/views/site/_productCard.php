<?php

declare(strict_types=1);

/** @var common\models\Product $product */

use common\repositories\CompareRepository;
use common\repositories\WishlistRepository;
use yii\helpers\Html;
use yii\helpers\Url;

$minPrice = $product->getMinPrice();
$image = $product->getMainImage();
$url = ['/product/view', 'slug' => $product->slug];
$hasSale = $product->hasActiveSale();

$inWishlist = false;
$inCompare = false;
if (!Yii::$app->user->isGuest) {
    $wishlistRepository = Yii::$container->get(WishlistRepository::class);
    $inWishlist = $wishlistRepository->findOne((int) Yii::$app->user->id, (int) $product->id) !== null;
    $compareRepository = Yii::$container->get(CompareRepository::class);
    $inCompare = $compareRepository->findOne((int) Yii::$app->user->id, (int) $product->id) !== null;
}
?>
<div class="product-card">
    <div class="product-card-actions d-flex gap-1">
        <?= Html::beginForm(['/wishlist/toggle'], 'post', ['class' => 'd-inline']) ?>
        <?= Html::hiddenInput('productId', (string) $product->id) ?>
        <?= Html::submitButton('<i class="bi ' . ($inWishlist ? 'bi-heart-fill' : 'bi-heart') . '"></i>', [
            'class' => 'btn btn-sm btn-light border',
            'title' => Yii::t('app', 'Sevimlilar'),
            'encode' => false,
        ]) ?>
        <?= Html::endForm() ?>
        <?= Html::beginForm(['/compare/toggle'], 'post', ['class' => 'd-inline']) ?>
        <?= Html::hiddenInput('productId', (string) $product->id) ?>
        <?= Html::submitButton('<i class="bi ' . ($inCompare ? 'bi-check-square-fill' : 'bi-arrow-left-right') . '"></i>', [
            'class' => 'btn btn-sm btn-light border',
            'title' => Yii::t('app', 'Solishtirish'),
            'encode' => false,
        ]) ?>
        <?= Html::endForm() ?>
    </div>
    <a href="<?= Url::to($url) ?>" class="product-card-image">
        <?php if ($hasSale): ?>
            <span class="badge text-bg-danger position-absolute" style="top: .5rem; left: .5rem; z-index: 2;"><?= Yii::t('app', 'Chegirma') ?></span>
        <?php endif; ?>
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
                <?= Html::encode(number_format((float) $minPrice, 0, '.', ' ')) ?> <?= Yii::t('app', 'so\'m') ?>
            <?php else: ?>
                <span class="text-body-secondary small fw-normal"><?= Yii::t('app', 'Mavjud emas') ?></span>
            <?php endif; ?>
        </div>
    </div>
</div>
