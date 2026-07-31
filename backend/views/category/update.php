<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Category $model */
/** @var common\models\Category[] $categories */

use yii\helpers\Html;

$this->title = 'Kategoriyani tahrirlash: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Kategoriyalar', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="category-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'categories' => $categories,
    ]) ?>

</div>
