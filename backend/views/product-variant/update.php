<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\ProductVariant $model */
/** @var common\models\Product $product */
/** @var common\models\Attribute[] $attributes */
/** @var int[] $selectedValueIds */

use yii\helpers\Html;

$this->title = 'Variantni tahrirlash: ' . $product->name;
$this->params['breadcrumbs'][] = ['label' => 'Mahsulotlar', 'url' => ['/product/index']];
$this->params['breadcrumbs'][] = ['label' => $product->name, 'url' => ['/product/update', 'id' => $product->id]];
$this->params['breadcrumbs'][] = 'Variantni tahrirlash';
?>
<div class="product-variant-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'product' => $product,
        'attributes' => $attributes,
        'selectedValueIds' => $selectedValueIds,
    ]) ?>

</div>
