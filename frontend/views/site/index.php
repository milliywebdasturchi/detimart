<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Product[] $latestProducts */
/** @var array<int, array{category: common\models\Category, products: common\models\Product[]}> $categorySections */
/** @var common\models\Banner[] $banners */

use yii\helpers\Html;

$this->title = 'DETIMART.UZ — ' . Yii::t('app', 'Bolalar kiyim-kechagi va parfyumeriyasi');
$this->params['meta_description'] = 'DETIMART.UZ — ' . Yii::t('app', 'O\'zbekiston bo\'ylab bolalar kiyim-kechaklari va parfyumeriya mahsulotlarini onlayn xarid qiling.');
?>
<div class="site-index">

    <?php if ($banners !== []): ?>
        <div id="homeBannerCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
            <div class="carousel-inner rounded">
                <?php foreach ($banners as $index => $banner): ?>
                    <div class="carousel-item<?= $index === 0 ? ' active' : '' ?>">
                        <?php if ($banner->url !== null && $banner->url !== ''): ?>
                            <a href="<?= Html::encode($banner->url) ?>">
                                <img src="<?= Html::encode($banner->image) ?>" class="d-block w-100" alt="<?= Html::encode($banner->title) ?>">
                            </a>
                        <?php else: ?>
                            <img src="<?= Html::encode($banner->image) ?>" class="d-block w-100" alt="<?= Html::encode($banner->title) ?>">
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php if (count($banners) > 1): ?>
                <button class="carousel-control-prev" type="button" data-bs-target="#homeBannerCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#homeBannerCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                </button>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="shop-hero p-4 p-lg-5 mb-4">
        <div class="row align-items-center position-relative">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold mb-3"><?= Yii::t('app', 'Farzandingiz uchun') ?> <span><?= Yii::t('app', 'did bilan') ?></span> <?= Yii::t('app', 'tanlangan kiyimlar') ?></h1>
                <p class="lead opacity-75 mb-4" style="max-width: 520px;">
                    <?= Yii::t('app', 'Bolalar kiyim-kechagi va parfyumeriya mahsulotlari — bir joyda, qulay va ishonchli.') ?>
                </p>
                <?= Html::a(Yii::t('app', 'Xarid qilishni boshlash'), ['/site/search'], ['class' => 'btn btn-lg', 'style' => 'background:var(--dm-pink);color:#fff;']) ?>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="shop-feature">
                <div class="shop-feature-icon"><i class="bi bi-truck"></i></div>
                <div>
                    <div class="fw-bold"><?= Yii::t('app', 'Tez yetkazib berish') ?></div>
                    <div class="small text-body-secondary"><?= Yii::t('app', 'O\'zbekiston bo\'ylab') ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="shop-feature">
                <div class="shop-feature-icon"><i class="bi bi-credit-card"></i></div>
                <div>
                    <div class="fw-bold"><?= Yii::t('app', 'Qulay to\'lov') ?></div>
                    <div class="small text-body-secondary"><?= Yii::t('app', 'Click, Payme yoki naqd') ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="shop-feature">
                <div class="shop-feature-icon"><i class="bi bi-headset"></i></div>
                <div>
                    <div class="fw-bold"><?= Yii::t('app', 'Onlayn qo\'llab-quvvatlash') ?></div>
                    <div class="small text-body-secondary"><?= Yii::t('app', 'Savollaringizga javob beramiz') ?></div>
                </div>
            </div>
        </div>
    </div>

    <?php if ($latestProducts !== []): ?>
        <div class="shop-section">
            <div class="shop-ribbon">
                <h2><?= Yii::t('app', 'Yangi mahsulotlar') ?></h2>
            </div>
            <div class="p-3">
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
                    <?php foreach ($latestProducts as $product): ?>
                        <div class="col"><?= $this->render('_productCard', ['product' => $product]) ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php foreach ($categorySections as $section): ?>
        <div class="shop-section">
            <div class="shop-ribbon">
                <h2><?= Html::encode($section['category']->name) ?></h2>
                <?= Html::a(Yii::t('app', 'Barchasini ko\'rish') . ' &rarr;', ['/category/view', 'slug' => $section['category']->slug], ['encode' => false]) ?>
            </div>
            <div class="p-3">
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
                    <?php foreach ($section['products'] as $product): ?>
                        <div class="col"><?= $this->render('_productCard', ['product' => $product]) ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if ($latestProducts === [] && $categorySections === []): ?>
        <div class="text-center text-body-secondary py-5">
            <i class="bi bi-box-seam fs-1 d-block mb-2"></i>
            <?= Yii::t('app', 'Tez orada yangi mahsulotlar qo\'shiladi.') ?>
        </div>
    <?php endif; ?>

</div>
