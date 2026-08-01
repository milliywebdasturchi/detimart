<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var common\models\Banner $model */

use common\models\Banner;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$toLocal = static fn (?int $timestamp): string => $timestamp !== null ? date('Y-m-d\TH:i', $timestamp) : '';
?>

<div class="banner-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'image')->textInput(['maxlength' => true, 'placeholder' => 'https://...'])
                ->hint('Rasm URL manzili.') ?>
            <?= $form->field($model, 'url')->textInput(['maxlength' => true, 'placeholder' => '/category/view?slug=...']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'position')->dropDownList([
                Banner::POSITION_HOME_SLIDER => 'Bosh sahifa sliderı',
                Banner::POSITION_CATEGORY_TOP => 'Kategoriya sahifasi (yuqorisi)',
            ]) ?>
            <?= $form->field($model, 'sort_order')->textInput(['type' => 'number']) ?>
            <?= $form->field($model, 'status')->dropDownList([
                Banner::STATUS_ACTIVE => 'Faol',
                Banner::STATUS_INACTIVE => 'Nofaol',
            ]) ?>
            <div class="row">
                <div class="col-6">
                    <label class="form-label small fw-semibold">Boshlanish sanasi (ixtiyoriy)</label>
                    <input type="datetime-local" name="Banner[starts_at]" class="form-control" value="<?= $toLocal($model->starts_at) ?>">
                </div>
                <div class="col-6">
                    <label class="form-label small fw-semibold">Tugash sanasi (ixtiyoriy)</label>
                    <input type="datetime-local" name="Banner[ends_at]" class="form-control" value="<?= $toLocal($model->ends_at) ?>">
                </div>
            </div>
        </div>
    </div>

    <div class="form-group mt-3">
        <?= Html::submitButton('Saqlash', ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Bekor qilish', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
