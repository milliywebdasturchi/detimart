<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\CustomerAddress[] $addresses */
/** @var frontend\models\AddressForm $model */

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = Yii::t('app', 'Manzillarim');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="address-index">

    <?= $this->render('//layouts/_cabinetNav') ?>

    <div class="row g-4">
        <div class="col-lg-7">
            <?php if ($addresses === []): ?>
                <p class="text-body-secondary"><?= Yii::t('app', 'Hozircha saqlangan manzillaringiz yo\'q.') ?></p>
            <?php else: ?>
                <?php foreach ($addresses as $address): ?>
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <?php if ($address->title !== null && $address->title !== ''): ?>
                                        <div class="fw-semibold"><?= Html::encode($address->title) ?></div>
                                    <?php endif; ?>
                                    <div><?= Html::encode($address->full_name) ?> · <?= Html::encode($address->phone) ?></div>
                                    <div class="small text-body-secondary"><?= Html::encode($address->region) ?>, <?= Html::encode($address->address_line) ?></div>
                                </div>
                                <?php if ($address->is_default): ?>
                                    <span class="badge text-bg-success"><?= Yii::t('app', 'Asosiy') ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="d-flex gap-2 mt-3">
                                <?php if (!$address->is_default): ?>
                                    <?= Html::beginForm(['set-default', 'id' => $address->id], 'post', ['class' => 'd-inline']) ?>
                                    <?= Html::submitButton(Yii::t('app', 'Asosiy qilish'), ['class' => 'btn btn-sm btn-outline-primary']) ?>
                                    <?= Html::endForm() ?>
                                <?php endif; ?>
                                <?= Html::beginForm(['delete', 'id' => $address->id], 'post', ['class' => 'd-inline']) ?>
                                <?= Html::submitButton(Yii::t('app', 'O\'chirish'), ['class' => 'btn btn-sm btn-outline-danger']) ?>
                                <?= Html::endForm() ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="col-lg-5">
            <div class="card">
                <div class="card-header"><strong><?= Yii::t('app', 'Yangi manzil qo\'shish') ?></strong></div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin(['action' => ['create']]); ?>
                    <?= $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
                    <?= $form->field($model, 'fullName')->textInput(['maxlength' => 255]) ?>
                    <?= $form->field($model, 'phone')->textInput(['placeholder' => '998901234567']) ?>
                    <?= $form->field($model, 'region')->textInput(['maxlength' => 255]) ?>
                    <?= $form->field($model, 'addressLine')->textarea(['rows' => 2]) ?>
                    <?= $form->field($model, 'isDefault')->checkbox() ?>
                    <?= Html::submitButton(Yii::t('app', 'Qo\'shish'), ['class' => 'btn btn-primary w-100']) ?>
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>

</div>
