<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Product $model */
/** @var common\models\Category[] $categories */
/** @var common\models\Brand[] $brands */
/** @var int[] $selectedCategoryIds */
/** @var string[] $imagePaths */

use yii\helpers\Html;

$this->title = 'Yangi mahsulot';
$this->params['breadcrumbs'][] = ['label' => 'Mahsulotlar', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'categories' => $categories,
        'brands' => $brands,
        'selectedCategoryIds' => $selectedCategoryIds,
        'imagePaths' => $imagePaths,
    ]) ?>

</div>
