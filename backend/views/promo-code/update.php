<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\PromoCode $model */

$this->title = 'Promo kodni tahrirlash: ' . $model->code;
$this->params['breadcrumbs'][] = ['label' => 'Promo kodlar', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="promo-code-update">

    <div class="card">
        <div class="card-body">
            <?= $this->render('_form', [
                'model' => $model,
            ]) ?>
        </div>
    </div>

</div>
