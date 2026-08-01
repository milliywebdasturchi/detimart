<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Product $product */
/** @var common\models\Review[] $reviews */
/** @var float|null $averageRating */
/** @var int $reviewCount */
/** @var common\models\Review|null $ownReview */

use common\models\ProductVariant;
use common\models\Review;
use common\repositories\CompareRepository;
use common\repositories\WishlistRepository;
use yii\helpers\Html;

$renderStars = static function (float $rating): string {
    $html = '';
    for ($i = 1; $i <= 5; $i++) {
        $html .= '<i class="bi ' . ($i <= round($rating) ? 'bi-star-fill' : 'bi-star') . '"></i>';
    }

    return $html;
};

$this->title = $product->seo_title ?: $product->name;
$this->params['meta_description'] = $product->seo_description;
$this->params['meta_keywords'] = $product->seo_keywords;
$this->params['breadcrumbs'][] = $this->title;

$inWishlist = false;
$inCompare = false;
if (!Yii::$app->user->isGuest) {
    $wishlistRepository = Yii::$container->get(WishlistRepository::class);
    $inWishlist = $wishlistRepository->findOne((int) Yii::$app->user->id, (int) $product->id) !== null;
    $compareRepository = Yii::$container->get(CompareRepository::class);
    $inCompare = $compareRepository->findOne((int) Yii::$app->user->id, (int) $product->id) !== null;
}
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
            <div class="d-flex justify-content-between align-items-start gap-2">
                <h1><?= Html::encode($product->name) ?></h1>
                <div class="d-flex gap-2 flex-shrink-0">
                    <?= Html::beginForm(['/wishlist/toggle'], 'post', ['class' => 'd-inline']) ?>
                    <?= Html::hiddenInput('productId', (string) $product->id) ?>
                    <?= Html::submitButton(
                        '<i class="bi ' . ($inWishlist ? 'bi-heart-fill' : 'bi-heart') . '"></i> ' . Yii::t('app', 'Sevimlilar'),
                        ['class' => 'btn btn-sm btn-outline-danger', 'encode' => false],
                    ) ?>
                    <?= Html::endForm() ?>
                    <?= Html::beginForm(['/compare/toggle'], 'post', ['class' => 'd-inline']) ?>
                    <?= Html::hiddenInput('productId', (string) $product->id) ?>
                    <?= Html::submitButton(
                        '<i class="bi ' . ($inCompare ? 'bi-check-square-fill' : 'bi-arrow-left-right') . '"></i> ' . Yii::t('app', 'Solishtirish'),
                        ['class' => 'btn btn-sm btn-outline-secondary', 'encode' => false],
                    ) ?>
                    <?= Html::endForm() ?>
                </div>
            </div>
            <?php if ($product->brand !== null): ?>
                <p class="text-body-secondary"><?= Html::encode($product->brand->name) ?></p>
            <?php endif; ?>

            <?php if ($reviewCount > 0): ?>
                <a href="#reviews" class="text-decoration-none d-inline-flex align-items-center gap-1 mb-2">
                    <span class="text-warning"><?= $renderStars((float) $averageRating) ?></span>
                    <span class="small text-body-secondary">
                        <?= Html::encode(number_format((float) $averageRating, 1)) ?> (<?= Yii::t('app', '{count} ta sharh', ['count' => $reviewCount]) ?>)
                    </span>
                </a>
            <?php endif; ?>

            <div class="mb-3"><?= $product->description ?></div>

            <h5><?= Yii::t('app', 'Variantlar') ?></h5>
            <?php if ($product->variants === []): ?>
                <p class="text-body-secondary"><?= Yii::t('app', 'Hozircha variantlar mavjud emas.') ?></p>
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
                                <?php if ($variant->hasActiveSale()): ?>
                                    <div class="mt-1">
                                        <span class="text-body-secondary text-decoration-line-through small">
                                            <?= Html::encode(number_format((float) $variant->price, 0, '.', ' ')) ?> <?= Yii::t('app', 'so\'m') ?>
                                        </span>
                                        <span class="fw-bold text-danger ms-1">
                                            <?= Html::encode(number_format((float) $variant->sale_price, 0, '.', ' ')) ?> <?= Yii::t('app', 'so\'m') ?>
                                        </span>
                                        <span class="badge text-bg-danger ms-1">-<?= $variant->getDiscountPercent() ?>%</span>
                                    </div>
                                <?php else: ?>
                                    <div class="fw-bold mt-1"><?= Html::encode(number_format((float) $variant->price, 0, '.', ' ')) ?> <?= Yii::t('app', 'so\'m') ?></div>
                                <?php endif; ?>
                                <div class="small text-body-secondary">
                                    <?= $variant->stock_quantity > 0
                                        ? Yii::t('app', '{qty} dona omborda', ['qty' => $variant->stock_quantity])
                                        : Yii::t('app', 'Omborda yo\'q') ?>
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
                                <?= Html::submitButton(Yii::t('app', 'Savatga qo\'shish'), ['class' => 'btn btn-primary btn-sm']) ?>
                                <?= Html::endForm() ?>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div id="reviews" class="row mt-5">
        <div class="col-lg-8">
            <h3 class="h5 mb-3"><?= Yii::t('app', 'Sharhlar') ?><?= $reviewCount > 0 ? " ({$reviewCount})" : '' ?></h3>

            <?php if ($reviews === []): ?>
                <p class="text-body-secondary"><?= Yii::t('app', 'Hozircha sharhlar yo\'q. Birinchi bo\'lib fikr bildiring!') ?></p>
            <?php else: ?>
                <?php foreach ($reviews as $review): ?>
                    <div class="card mb-2">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <span class="text-warning small"><?= $renderStars((float) $review->rating) ?></span>
                                    <span class="fw-semibold ms-1"><?= Html::encode($review->user->full_name ?? $review->user->phone) ?></span>
                                    <?php if ($review->isVerifiedPurchase()): ?>
                                        <span class="badge text-bg-success ms-1"><?= Yii::t('app', 'Tasdiqlangan xarid') ?></span>
                                    <?php endif; ?>
                                </div>
                                <span class="small text-body-secondary"><?= Yii::$app->formatter->asDatetime($review->created_at, 'php:d.m.Y') ?></span>
                            </div>
                            <p class="mb-0 mt-2"><?= Html::encode($review->comment) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="col-lg-4">
            <?php if (Yii::$app->user->isGuest): ?>
                <div class="card">
                    <div class="card-body">
                        <p class="small text-body-secondary mb-2"><?= Yii::t('app', 'Sharh qoldirish uchun tizimga kiring.') ?></p>
                        <?= Html::a(Yii::t('app', 'Kirish'), ['/auth/request-code'], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                    </div>
                </div>
            <?php elseif ($ownReview !== null): ?>
                <div class="card">
                    <div class="card-body small text-body-secondary">
                        <?= Yii::t('app', 'Siz bu mahsulotga sharh qoldirgansiz') ?>
                        (<?= Html::encode($ownReview->getStatusLabel()) ?>).
                    </div>
                </div>
            <?php else: ?>
                <div class="card">
                    <div class="card-header"><strong><?= Yii::t('app', 'Sharh qoldirish') ?></strong></div>
                    <div class="card-body">
                        <?= Html::beginForm(['/review/create'], 'post') ?>
                        <?= Html::hiddenInput('productId', (string) $product->id) ?>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold"><?= Yii::t('app', 'Baho') ?></label>
                            <select name="rating" class="form-select" required>
                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                    <option value="<?= $i ?>"><?= str_repeat('★', $i) ?> (<?= $i ?>)</option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold"><?= Yii::t('app', 'Fikringiz') ?></label>
                            <textarea name="comment" class="form-control" rows="3" required></textarea>
                        </div>
                        <?= Html::submitButton(Yii::t('app', 'Yuborish'), ['class' => 'btn btn-primary w-100']) ?>
                        <?= Html::endForm() ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>
