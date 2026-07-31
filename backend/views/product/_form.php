<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var common\models\Product $model */
/** @var common\models\Category[] $categories */
/** @var common\models\Brand[] $brands */
/** @var int[] $selectedCategoryIds */
/** @var string[] $imagePaths */

use common\models\Product;
use yii\bootstrap5\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

// Builds [id => 'indented name'] labels for the category checkbox list.
$buildCategoryOptions = function (array $categories) {
    $byParent = [];
    foreach ($categories as $category) {
        $byParent[$category->parent_id ?? 0][] = $category;
    }

    $options = [];
    $walk = function (int $parentId, int $depth) use (&$walk, &$byParent, &$options) {
        foreach ($byParent[$parentId] ?? [] as $category) {
            $options[$category->id] = str_repeat('— ', $depth) . $category->name;
            $walk($category->id, $depth + 1);
        }
    };
    $walk(0, 0);

    return $options;
};

$categoryOptions = $buildCategoryOptions($categories);
$brandOptions = ArrayHelper::map($brands, 'id', 'name');
?>

<div class="product-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'slug')->textInput(['maxlength' => true, 'placeholder' => 'bo\'sh qoldirilsa nomdan avtomatik yaratiladi']) ?>
            <?= $form->field($model, 'brand_id')->dropDownList($brandOptions, ['prompt' => '— Brend tanlanmagan —']) ?>
            <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

            <div class="mb-3">
                <label class="form-label fw-semibold small">Rasmlar (har bir qatorda bitta yo'l/URL)</label>
                <?= Html::textarea('imagePaths', implode("\n", $imagePaths), ['class' => 'form-control', 'rows' => 4]) ?>
            </div>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'sort_order')->textInput(['type' => 'number']) ?>
            <?= $form->field($model, 'status')->dropDownList([
                Product::STATUS_ACTIVE => 'Faol',
                Product::STATUS_INACTIVE => 'Nofaol',
            ]) ?>

            <div class="mb-3">
                <label class="form-label fw-semibold small">Kategoriyalar</label>
                <div class="border rounded p-2" style="max-height: 260px; overflow-y: auto;">
                    <?= Html::checkboxList('categoryIds', $selectedCategoryIds, $categoryOptions, [
                        'item' => static function ($index, $label, $name, $checked, $value) {
                            return Html::tag(
                                'div',
                                Html::checkbox($name, $checked, ['value' => $value, 'label' => $label, 'class' => 'form-check-input']),
                                ['class' => 'form-check'],
                            );
                        },
                    ]) ?>
                </div>
            </div>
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
