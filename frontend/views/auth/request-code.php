<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\PhoneRequestForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = Yii::t('app', 'Telefon raqami orqali kirish');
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
                        <h2 class="fw-bold mb-3 login-brand-title"><?= Yii::t('app', 'Xush kelibsiz') ?></h2>
                        <p class="opacity-75 mb-0 login-brand-text">
                            <?= Yii::t('app', 'Telefon raqamingizni kiriting, biz sizga SMS orqali tasdiqlash kodini yuboramiz.') ?>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <div class="p-4 p-lg-5">
                    <div class="text-center mb-4">
                        <div class="d-md-none mb-3 fw-bold fs-4">DETIMART</div>
                        <h1 class="h3 fw-bold mb-1"><?= Html::encode($this->title) ?></h1>
                        <p class="text-body-secondary small"><?= Yii::t('app', 'Kirish uchun telefon raqamingizni kiriting') ?></p>
                    </div>

                    <?php $form = ActiveForm::begin(['id' => 'phone-request-form']); ?>

                    <div class="mb-4">
                        <?= $form->field($model, 'phone', [
                            'options' => ['class' => 'mb-0'],
                            'template' => sprintf($htmlIcon, '+&#128222;'),
                            'inputOptions' => [
                                'class' => 'form-control',
                                'placeholder' => '998901234567',
                                'autofocus' => true,
                            ],
                        ])->textInput()->label(Yii::t('app', 'Telefon raqami'), $labelOptions) ?>
                    </div>

                    <div class="d-grid">
                        <?= Html::submitButton(
                            Yii::t('app', 'SMS kod olish'),
                            [
                                'class' => 'btn login-btn btn-lg rounded-3 text-white',
                                'name' => 'request-code-button',
                            ],
                        ) ?>
                    </div>

                    <?php ActiveForm::end(); ?>

                    <div class="text-body-secondary text-center mt-3 small">
                        <?= Html::a(Yii::t('app', 'Admin sifatida kirish'), ['site/login']) ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
