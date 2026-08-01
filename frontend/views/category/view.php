<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Category $category */
/** @var common\models\Product[] $products */
/** @var yii\data\Pagination $pagination */
/** @var common\models\Banner[] $banners */

use yii\helpers\Html;
use yii\widgets\LinkPager;

$this->title = $category->seo_title ?: $category->name;
$this->params['meta_description'] = $category->seo_description;
$this->params['meta_keywords'] = $category->seo_keywords;
$this->params['breadcrumbs'][] = $category->name;
?>
<div class="category-view">

    <?php foreach ($banners as $banner): ?>
        <div class="mb-4">
            <?php if ($banner->url !== null && $banner->url !== ''): ?>
                <a href="<?= Html::encode($banner->url) ?>">
                    <img src="<?= Html::encode($banner->image) ?>" class="img-fluid rounded w-100" alt="<?= Html::encode($banner->title) ?>">
                </a>
            <?php else: ?>
                <img src="<?= Html::encode($banner->image) ?>" class="img-fluid rounded w-100" alt="<?= Html::encode($banner->title) ?>">
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

    <h1 class="h3 mb-3"><?= Html::encode($category->name) ?></h1>

    <?php if ($category->description !== null && $category->description !== ''): ?>
        <div class="text-body-secondary mb-4"><?= $category->description ?></div>
    <?php endif; ?>

    <?php if ($products === []): ?>
        <div class="text-center text-body-secondary py-5">
            <i class="bi bi-box-seam fs-1 d-block mb-2"></i>
            <?= Yii::t('app', 'Bu kategoriyada hozircha mahsulotlar mavjud emas.') ?>
        </div>
    <?php else: ?>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 mb-4">
            <?php foreach ($products as $product): ?>
                <div class="col"><?= $this->render('//site/_productCard', ['product' => $product]) ?></div>
            <?php endforeach; ?>
        </div>

        <?= LinkPager::widget(['pagination' => $pagination]) ?>
    <?php endif; ?>

</div>
