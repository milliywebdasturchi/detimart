<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var common\models\Brand $model */

use common\models\Brand;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

?>

<div class="brand-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'slug')->textInput(['maxlength' => true, 'placeholder' => 'bo\'sh qoldirilsa nomdan avtomatik yaratiladi']) ?>
            <?= $form->field($model, 'logo')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'description')->textarea(['rows' => 5]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'sort_order')->textInput(['type' => 'number']) ?>
            <?= $form->field($model, 'status')->dropDownList([
                Brand::STATUS_ACTIVE => 'Faol',
                Brand::STATUS_INACTIVE => 'Nofaol',
            ]) ?>
        </div>
    </div>

    <h5 class="mt-3">SEO</h5>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'seo_title')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'seo_keywords')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'seo_description')->textarea(['rows' => 3]) ?>
        </div>
    </div>

    <div class="form-group mt-3">
        <?= Html::submitButton('Saqlash', ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Bekor qilish', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
