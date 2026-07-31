<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Product $model */
/** @var common\models\Category[] $categories */
/** @var common\models\Brand[] $brands */
/** @var int[] $selectedCategoryIds */
/** @var string[] $imagePaths */
/** @var common\models\ProductVariant[] $variants */

use common\models\ProductVariant;
use yii\helpers\Html;

$this->title = 'Mahsulotni tahrirlash: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Mahsulotlar', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'categories' => $categories,
        'brands' => $brands,
        'selectedCategoryIds' => $selectedCategoryIds,
        'imagePaths' => $imagePaths,
    ]) ?>

    <hr class="my-4">

    <h3>Variantlar</h3>
    <p>
        <?= Html::a('Variant qo\'shish', ['/product-variant/create', 'productId' => $model->id], ['class' => 'btn btn-success btn-sm']) ?>
    </p>

    <table class="table table-striped">
        <thead>
        <tr>
            <th>SKU</th>
            <th>Xususiyatlar</th>
            <th>Narx</th>
            <th>Ombor</th>
            <th>Holati</th>
            <th class="text-end">Amallar</th>
        </tr>
        </thead>
        <tbody>
        <?php if ($variants === []): ?>
            <tr>
                <td colspan="6" class="text-center text-body-secondary">Variantlar mavjud emas.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($variants as $variant): ?>
                <tr>
                    <td><?= Html::encode($variant->sku ?? '—') ?></td>
                    <td>
                        <?php foreach ($variant->attributeValues as $value): ?>
                            <span class="badge text-bg-light border"><?= Html::encode($value->value) ?></span>
                        <?php endforeach; ?>
                    </td>
                    <td><?= Html::encode($variant->price) ?></td>
                    <td><?= $variant->stock_quantity ?></td>
                    <td>
                        <?= $variant->status === ProductVariant::STATUS_ACTIVE
                            ? '<span class="badge text-bg-success">Faol</span>'
                            : '<span class="badge text-bg-secondary">Nofaol</span>' ?>
                    </td>
                    <td class="text-end">
                        <?= Html::a('Tahrirlash', ['/product-variant/update', 'id' => $variant->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                        <?= Html::a('O\'chirish', ['/product-variant/delete', 'id' => $variant->id], [
                            'class' => 'btn btn-sm btn-outline-danger',
                            'data' => [
                                'method' => 'post',
                                'confirm' => 'Ushbu variantni o\'chirishga ishonchingiz komilmi?',
                            ],
                        ]) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>

</div>
