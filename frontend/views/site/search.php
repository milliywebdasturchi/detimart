<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var string $query */
/** @var common\models\Product[] $products */

use yii\helpers\Html;

$this->title = $query !== '' ? '"' . $query . '" bo\'yicha qidiruv natijalari' : 'Qidiruv';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-search">

    <h1 class="h3 mb-4"><?= Html::encode($this->title) ?></h1>

    <?php if ($query === ''): ?>
        <p class="text-body-secondary">Qidiruv uchun mahsulot nomini kiriting.</p>
    <?php elseif ($products === []): ?>
        <div class="text-center text-body-secondary py-5">
            <i class="bi bi-search fs-1 d-block mb-2"></i>
            "<?= Html::encode($query) ?>" bo'yicha hech narsa topilmadi.
        </div>
    <?php else: ?>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
            <?php foreach ($products as $product): ?>
                <div class="col"><?= $this->render('_productCard', ['product' => $product]) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>
