<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var int $productCount */
/** @var int $categoryCount */
/** @var int $brandCount */

use yii\helpers\Html;

$this->title = 'Boshqaruv paneli';

$boxes = [
    ['count' => $productCount, 'label' => 'Mahsulotlar', 'icon' => 'bi-box-seam', 'bg' => 'text-bg-primary', 'url' => ['/product/index']],
    ['count' => $categoryCount, 'label' => 'Kategoriyalar', 'icon' => 'bi-diagram-3', 'bg' => 'text-bg-success', 'url' => ['/category/index']],
    ['count' => $brandCount, 'label' => 'Brendlar', 'icon' => 'bi-tags', 'bg' => 'text-bg-warning', 'url' => ['/brand/index']],
];
?>
<div class="site-index">

    <div class="row">
        <?php foreach ($boxes as $box): ?>
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="small-box <?= $box['bg'] ?>">
                    <div class="inner">
                        <h3><?= $box['count'] ?></h3>
                        <p><?= Html::encode($box['label']) ?></p>
                    </div>
                    <i class="small-box-icon bi <?= $box['icon'] ?>"></i>
                    <?= Html::a('Ko\'rish <i class="bi bi-arrow-right-circle ms-1"></i>', $box['url'], [
                        'class' => 'small-box-footer',
                        'encode' => false,
                    ]) ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</div>
