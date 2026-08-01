<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\BlogPost $model */

$this->title = 'Yangi maqola';
$this->params['breadcrumbs'][] = ['label' => 'Blog', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="blog-create">

    <div class="card">
        <div class="card-body">
            <?= $this->render('_form', [
                'model' => $model,
            ]) ?>
        </div>
    </div>

</div>
