<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var common\models\ProductVariant $model */
/** @var common\models\Product $product */
/** @var common\models\Attribute[] $attributes */
/** @var int[] $selectedValueIds */

use common\models\ProductVariant;
use yii\bootstrap5\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

$toLocal = static fn (?int $timestamp): string => $timestamp !== null ? date('Y-m-d\TH:i', $timestamp) : '';
?>

<div class="product-variant-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'sku')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'price')->textInput(['type' => 'number', 'step' => '0.01']) ?>
            <?= $form->field($model, 'sale_price')->textInput(['type' => 'number', 'step' => '0.01'])
                ->hint('Bo\'sh qoldirilsa chegirma qo\'llanilmaydi.') ?>
            <div class="row">
                <div class="col-6">
                    <label class="form-label small fw-semibold">Chegirma boshlanishi (ixtiyoriy)</label>
                    <input type="datetime-local" name="ProductVariant[sale_starts_at]" class="form-control" value="<?= $toLocal($model->sale_starts_at) ?>">
                </div>
                <div class="col-6">
                    <label class="form-label small fw-semibold">Chegirma tugashi (ixtiyoriy)</label>
                    <input type="datetime-local" name="ProductVariant[sale_ends_at]" class="form-control" value="<?= $toLocal($model->sale_ends_at) ?>">
                </div>
            </div>
            <?php if ($model->isNewRecord): ?>
                <?= $form->field($model, 'stock_quantity')->textInput(['type' => 'number'])
                    ->hint('Boshlang\'ich ombor qoldig\'i. Keyinchalik faqat Ombor bo\'limidagi Kirim/Chiqim orqali o\'zgartiriladi.') ?>
            <?php else: ?>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Ombor qoldig'i</label>
                    <input type="text" class="form-control" value="<?= $model->stock_quantity ?> dona" disabled>
                    <div class="form-text">
                        Qoldiqni o'zgartirish uchun
                        <?= Html::a('Ombor bo\'limi', ['/warehouse/index', 'variantId' => $model->id]) ?>
                        dan foydalaning.
                    </div>
                </div>
            <?php endif; ?>
            <?= $form->field($model, 'image')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'status')->dropDownList([
                ProductVariant::STATUS_ACTIVE => 'Faol',
                ProductVariant::STATUS_INACTIVE => 'Nofaol',
            ]) ?>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold small">Xususiyatlar</label>
            <?php foreach ($attributes as $attribute): ?>
                <div class="mb-3">
                    <div class="fw-semibold small text-body-secondary"><?= Html::encode($attribute->name) ?></div>
                    <?= Html::checkboxList('attributeValueIds', $selectedValueIds, ArrayHelper::map($attribute->values, 'id', 'value'), [
                        'item' => static function ($index, $label, $name, $checked, $value) {
                            return Html::tag(
                                'div',
                                Html::checkbox($name, $checked, ['value' => $value, 'label' => $label, 'class' => 'form-check-input']),
                                ['class' => 'form-check form-check-inline'],
                            );
                        },
                    ]) ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="form-group mt-3">
        <?= Html::submitButton('Saqlash', ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Bekor qilish', ['/product/update', 'id' => $product->id], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
