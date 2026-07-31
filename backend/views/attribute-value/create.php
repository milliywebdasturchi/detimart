<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var common\models\AttributeValue $model */
/** @var common\models\Attribute $attribute */

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = 'Yangi qiymat: ' . $attribute->name;
$this->params['breadcrumbs'][] = ['label' => 'Atributlar', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="attribute-value-create">

    <div class="card">
        <div class="card-body">
            <?php $form = ActiveForm::begin(); ?>

            <?= $form->field($model, 'value')->textInput(['maxlength' => true, 'autofocus' => true]) ?>
            <?= $form->field($model, 'slug')->textInput(['maxlength' => true, 'placeholder' => 'bo\'sh qoldirilsa qiymatdan avtomatik yaratiladi']) ?>
            <?= $form->field($model, 'sort_order')->textInput(['type' => 'number']) ?>

            <div class="form-group mt-3">
                <?= Html::submitButton('Saqlash', ['class' => 'btn btn-primary']) ?>
                <?= Html::a('Bekor qilish', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>

</div>
