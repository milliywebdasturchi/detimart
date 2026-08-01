<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\WishlistItem[] $items */

use yii\helpers\Html;

$this->title = Yii::t('app', 'Sevimlilar');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="wishlist-index">

    <?= $this->render('//layouts/_cabinetNav') ?>

    <?php if ($items === []): ?>
        <p class="text-body-secondary"><?= Yii::t('app', 'Sevimlilar ro\'yxati bo\'sh.') ?></p>
    <?php else: ?>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
            <?php foreach ($items as $item): ?>
                <div class="col">
                    <?= $this->render('//site/_productCard', ['product' => $item->product]) ?>
                    <?= Html::beginForm(['/wishlist/toggle'], 'post', ['class' => 'mt-1']) ?>
                    <?= Html::hiddenInput('productId', (string) $item->product_id) ?>
                    <?= Html::submitButton(Yii::t('app', 'Ro\'yxatdan olib tashlash'), ['class' => 'btn btn-sm btn-outline-danger w-100']) ?>
                    <?= Html::endForm() ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>
