<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\ProductVariant $model */
/** @var common\models\Product $product */
/** @var common\models\Attribute[] $attributes */
/** @var int[] $selectedValueIds */

$this->title = 'Yangi variant: ' . $product->name;
$this->params['breadcrumbs'][] = ['label' => 'Mahsulotlar', 'url' => ['/product/index']];
$this->params['breadcrumbs'][] = ['label' => $product->name, 'url' => ['/product/update', 'id' => $product->id]];
$this->params['breadcrumbs'][] = 'Yangi variant';
?>
<div class="product-variant-create">

    <div class="card">
        <div class="card-body">
            <?= $this->render('_form', [
                'model' => $model,
                'product' => $product,
                'attributes' => $attributes,
                'selectedValueIds' => $selectedValueIds,
            ]) ?>
        </div>
    </div>

</div>
