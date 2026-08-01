<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var common\models\BlogPost $model */

use common\models\BlogPost;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$toLocal = static fn (?int $timestamp): string => $timestamp !== null ? date('Y-m-d\TH:i', $timestamp) : '';
?>

<div class="blog-post-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-8">
            <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'slug')->textInput(['maxlength' => true, 'placeholder' => 'bo\'sh qoldirilsa sarlavhadan avtomatik yaratiladi']) ?>
            <?= $form->field($model, 'excerpt')->textarea(['rows' => 2, 'placeholder' => 'Qisqacha tavsif (ro\'yxatda ko\'rinadi)']) ?>
            <?= $form->field($model, 'content')->textarea(['rows' => 14]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'cover_image')->textInput(['maxlength' => true, 'placeholder' => 'https://...']) ?>
            <?= $form->field($model, 'status')->dropDownList([
                BlogPost::STATUS_DRAFT => 'Qoralama',
                BlogPost::STATUS_PUBLISHED => 'Chop etilgan',
            ]) ?>
            <label class="form-label small fw-semibold">Chop etish sanasi (ixtiyoriy)</label>
            <input type="datetime-local" name="BlogPost[published_at]" class="form-control mb-3" value="<?= $toLocal($model->published_at) ?>">

            <h6 class="mt-3">SEO</h6>
            <?= $form->field($model, 'seo_title')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'seo_keywords')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'seo_description')->textarea(['rows' => 3]) ?>
        </div>
    </div>

    <div class="form-group mt-3">
        <?= Html::submitButton('Saqlash', ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Bekor qilish', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
