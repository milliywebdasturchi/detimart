<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var common\models\Category $model */
/** @var common\models\Category[] $categories */

use common\models\Category;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

// Builds [id => 'indented name'] options for the parent dropdown, skipping the category
// being edited and its whole subtree so it can't become its own descendant.
$buildParentOptions = function (array $categories, ?int $excludeId) {
    $byParent = [];
    foreach ($categories as $category) {
        $byParent[$category->parent_id ?? 0][] = $category;
    }

    $options = [];
    $walk = function (int $parentId, int $depth) use (&$walk, &$byParent, &$options, $excludeId) {
        foreach ($byParent[$parentId] ?? [] as $category) {
            if ($category->id === $excludeId) {
                continue;
            }

            $options[$category->id] = str_repeat('— ', $depth) . $category->name;
            $walk($category->id, $depth + 1);
        }
    };
    $walk(0, 0);

    return $options;
};

$parentOptions = $buildParentOptions($categories, $model->id);
?>

<div class="category-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'slug')->textInput(['maxlength' => true, 'placeholder' => 'bo\'sh qoldirilsa nomdan avtomatik yaratiladi']) ?>
            <?= $form->field($model, 'parent_id')->dropDownList($parentOptions, ['prompt' => '— Asosiy kategoriya —']) ?>
            <?= $form->field($model, 'description')->textarea(['rows' => 5]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'image')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'banner_image')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'sort_order')->textInput(['type' => 'number']) ?>
            <?= $form->field($model, 'status')->dropDownList([
                Category::STATUS_ACTIVE => 'Faol',
                Category::STATUS_INACTIVE => 'Nofaol',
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
