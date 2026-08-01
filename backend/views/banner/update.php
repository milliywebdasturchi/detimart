<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Banner $model */

$this->title = 'Bannerni tahrirlash: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Bannerlar', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="banner-update">

    <div class="card">
        <div class="card-body">
            <?= $this->render('_form', [
                'model' => $model,
            ]) ?>
        </div>
    </div>

</div>
