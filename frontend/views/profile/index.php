<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var frontend\models\ProfileForm $model */
/** @var common\models\User $user */

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = Yii::t('app', 'Profil');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="profile-index">

    <?= $this->render('//layouts/_cabinetNav') ?>

    <div class="card" style="max-width: 480px;">
        <div class="card-header"><strong><?= Yii::t('app', 'Profil ma\'lumotlari') ?></strong></div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label small fw-semibold"><?= Yii::t('app', 'Telefon raqami') ?></label>
                <input type="text" class="form-control" value="<?= Html::encode($user->phone) ?>" disabled>
                <div class="form-text"><?= Yii::t('app', 'Telefon raqami tasdiqlash orqali kirishda ishlatiladi, uni o\'zgartirib bo\'lmaydi.') ?></div>
            </div>

            <?php $form = ActiveForm::begin(['action' => ['update']]); ?>
            <?= $form->field($model, 'fullName')->textInput(['maxlength' => 255]) ?>
            <?= Html::submitButton(Yii::t('app', 'Saqlash'), ['class' => 'btn btn-primary']) ?>
            <?php ActiveForm::end(); ?>
        </div>
    </div>

</div>
