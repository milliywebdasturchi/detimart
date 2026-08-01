<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var common\models\PromoCode $model */

use common\models\PromoCode;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$toLocal = static fn (?int $timestamp): string => $timestamp !== null ? date('Y-m-d\TH:i', $timestamp) : '';
?>

<div class="promo-code-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'code')->textInput(['maxlength' => true, 'style' => 'text-transform: uppercase;'])
                ->hint('Faqat lotin harflari va raqamlar, avtomatik katta harfga o\'tkaziladi.') ?>
            <?= $form->field($model, 'discount_type')->dropDownList([
                PromoCode::DISCOUNT_PERCENT => 'Foiz (%)',
                PromoCode::DISCOUNT_FIXED => 'Belgilangan summa (so\'m)',
            ]) ?>
            <?= $form->field($model, 'discount_value')->textInput(['type' => 'number', 'step' => '0.01']) ?>
            <?= $form->field($model, 'min_order_amount')->textInput(['type' => 'number', 'step' => '0.01'])
                ->hint('0 bo\'lsa cheklov yo\'q.') ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'usage_limit')->textInput(['type' => 'number'])
                ->hint('Bo\'sh qoldirilsa foydalanish soni cheklanmaydi.') ?>
            <?= $form->field($model, 'status')->dropDownList([
                PromoCode::STATUS_ACTIVE => 'Faol',
                PromoCode::STATUS_INACTIVE => 'Nofaol',
            ]) ?>
            <div class="row">
                <div class="col-6">
                    <label class="form-label small fw-semibold">Boshlanish sanasi (ixtiyoriy)</label>
                    <input type="datetime-local" name="PromoCode[valid_from]" class="form-control" value="<?= $toLocal($model->valid_from) ?>">
                </div>
                <div class="col-6">
                    <label class="form-label small fw-semibold">Tugash sanasi (ixtiyoriy)</label>
                    <input type="datetime-local" name="PromoCode[valid_until]" class="form-control" value="<?= $toLocal($model->valid_until) ?>">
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
