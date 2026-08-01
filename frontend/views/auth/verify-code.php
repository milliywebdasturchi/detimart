<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\PhoneVerifyForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = Yii::t('app', 'Kodni tasdiqlang');
$this->params['breadcrumbs'][] = $this->title;
$htmlIcon = <<<HTML
{label}<div class="input-group"><span class="input-group-text" aria-hidden="true">%s</span>{input}</div>{error}{hint}
HTML;
$labelOptions = ['class' => 'form-label fw-semibold small'];
?>
<div class="site-login d-flex align-items-center justify-content-center py-5">
    <div class="card border-0 overflow-hidden login-split-card">
        <div class="row g-0">

            <div class="col-md-5 d-none d-md-flex login-brand-panel text-white">
                <div class="d-flex flex-column justify-content-between p-4 p-lg-5 w-100">
                    <div class="fw-bold fs-4">DETIMART</div>
                    <div>
                        <h2 class="fw-bold mb-3 login-brand-title"><?= Yii::t('app', 'Deyarli tayyor') ?></h2>
                        <p class="opacity-75 mb-0 login-brand-text">
                            <?= Yii::t('app', '{phone} raqamiga yuborilgan 6 xonali kodni kiriting.', ['phone' => Html::encode($model->phone)]) ?>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <div class="p-4 p-lg-5">
                    <div class="text-center mb-4">
                        <div class="d-md-none mb-3 fw-bold fs-4">DETIMART</div>
                        <h1 class="h3 fw-bold mb-1"><?= Html::encode($this->title) ?></h1>
                        <p class="text-body-secondary small">
                            <?= Yii::t('app', '{phone} raqamiga SMS yuborildi', ['phone' => Html::encode($model->phone)]) ?>
                        </p>
                    </div>

                    <?php $form = ActiveForm::begin(['id' => 'phone-verify-form']); ?>

                    <?= $form->field($model, 'phone')->hiddenInput()->label(false) ?>

                    <div class="mb-4">
                        <?= $form->field($model, 'code', [
                            'options' => ['class' => 'mb-0'],
                            'template' => sprintf($htmlIcon, '&#128274;'),
                            'inputOptions' => [
                                'class' => 'form-control',
                                'placeholder' => '000000',
                                'autofocus' => true,
                                'maxlength' => 6,
                                'inputmode' => 'numeric',
                            ],
                        ])->textInput()->label(Yii::t('app', 'Tasdiqlash kodi'), $labelOptions) ?>
                    </div>

                    <div class="d-grid">
                        <?= Html::submitButton(
                            Yii::t('app', 'Tasdiqlash'),
                            [
                                'class' => 'btn login-btn btn-lg rounded-3 text-white',
                                'name' => 'verify-code-button',
                            ],
                        ) ?>
                    </div>

                    <?php ActiveForm::end(); ?>

                    <div class="text-body-secondary text-center mt-3 small">
                        <?= Html::a(Yii::t('app', 'Boshqa raqam bilan urinish'), ['auth/request-code']) ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
