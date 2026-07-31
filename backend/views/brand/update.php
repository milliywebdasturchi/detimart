<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Brand $model */

$this->title = 'Brendni tahrirlash: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Brendlar', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="brand-update">

    <div class="card">
        <div class="card-body">
            <?= $this->render('_form', [
                'model' => $model,
            ]) ?>
        </div>
    </div>

</div>
