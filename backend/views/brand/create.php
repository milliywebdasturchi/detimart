<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Brand $model */

use yii\helpers\Html;

$this->title = 'Yangi brend';
$this->params['breadcrumbs'][] = ['label' => 'Brendlar', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="brand-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
