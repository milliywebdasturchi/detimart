<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\PromoCode $model */

$this->title = 'Yangi promo kod';
$this->params['breadcrumbs'][] = ['label' => 'Promo kodlar', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="promo-code-create">

    <div class="card">
        <div class="card-body">
            <?= $this->render('_form', [
                'model' => $model,
            ]) ?>
        </div>
    </div>

</div>
