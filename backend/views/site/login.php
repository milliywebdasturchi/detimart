<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \common\models\LoginForm $model */

use common\widgets\Alert;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Tizimga kirish';
?>
<main class="login-box">
    <div class="login-logo">
        <i class="bi bi-shop"></i> <b>DETIMART</b> Admin
    </div>

    <?= Alert::widget() ?>

    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">Admin panelga kirish uchun ma'lumotlaringizni kiriting</p>

            <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

            <div class="input-group mb-3">
                <?= $form->field($model, 'username', [
                    'template' => '{input}{error}',
                    'options' => ['class' => ''],
                ])->textInput(['class' => 'form-control', 'placeholder' => 'Login', 'autofocus' => true])->label(false) ?>
                <div class="input-group-text"><span class="bi bi-person-fill"></span></div>
            </div>

            <div class="input-group mb-3">
                <?= $form->field($model, 'password', [
                    'template' => '{input}{error}',
                    'options' => ['class' => ''],
                ])->passwordInput(['class' => 'form-control', 'placeholder' => 'Parol'])->label(false) ?>
                <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
            </div>

            <div class="row">
                <div class="col-8">
                    <?= $form->field($model, 'rememberMe', [
                        'template' => '{input}',
                    ])->checkbox(['label' => 'Meni eslab qol']) ?>
                </div>
                <div class="col-4">
                    <div class="d-grid gap-2">
                        <?= Html::submitButton('Kirish', ['class' => 'btn btn-primary']) ?>
                    </div>
                </div>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</main>
