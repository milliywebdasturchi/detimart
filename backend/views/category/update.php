<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Category $model */
/** @var common\models\Category[] $categories */

$this->title = 'Kategoriyani tahrirlash: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Kategoriyalar', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="category-update">

    <div class="card">
        <div class="card-body">
            <?= $this->render('_form', [
                'model' => $model,
                'categories' => $categories,
            ]) ?>
        </div>
    </div>

</div>
