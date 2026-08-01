<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\ProductVariant[] $variants */

use common\models\ProductVariant;
use yii\helpers\Html;

$this->title = 'Ombor';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="warehouse-index">

    <div class="mb-3 d-flex flex-wrap gap-2">
        <?= Html::a('<i class="bi bi-clock-history me-1"></i>Ombor tarixi', ['/warehouse/movements'], ['class' => 'btn btn-outline-secondary btn-sm', 'encode' => false]) ?>
        <?= Html::a('<i class="bi bi-download me-1"></i>Excel (CSV) eksport', ['/warehouse/export'], ['class' => 'btn btn-outline-primary btn-sm', 'encode' => false]) ?>
        <?= Html::a('<i class="bi bi-upload me-1"></i>Excel (CSV) import', ['/warehouse/import'], ['class' => 'btn btn-outline-primary btn-sm', 'encode' => false]) ?>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0 align-middle">
                <thead>
                <tr>
                    <th>Mahsulot</th>
                    <th>SKU</th>
                    <th>Narx</th>
                    <th>Qoldiq</th>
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
                            <td><?= Html::a(Html::encode($variant->product->name), ['/product/update', 'id' => $variant->product_id]) ?></td>
                            <td><?= Html::encode($variant->sku ?? '—') ?></td>
                            <td><?= Html::encode(number_format((float) $variant->price, 0, '.', ' ')) ?> so'm</td>
                            <td>
                                <span class="badge <?= $variant->stock_quantity <= 5 ? 'text-bg-danger' : 'text-bg-light border' ?>">
                                    <?= $variant->stock_quantity ?> dona
                                </span>
                            </td>
                            <td>
                                <span class="badge <?= $variant->status === ProductVariant::STATUS_ACTIVE ? 'text-bg-success' : 'text-bg-secondary' ?>">
                                    <?= $variant->status === ProductVariant::STATUS_ACTIVE ? 'Faol' : 'Nofaol' ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <?= Html::a('Kirim', ['/warehouse/stock-in', 'variantId' => $variant->id], ['class' => 'btn btn-sm btn-outline-success']) ?>
                                <?= Html::a('Chiqim', ['/warehouse/stock-out', 'variantId' => $variant->id], ['class' => 'btn btn-sm btn-outline-danger']) ?>
                                <?= Html::a('Tarix', ['/warehouse/movements', 'variantId' => $variant->id], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
