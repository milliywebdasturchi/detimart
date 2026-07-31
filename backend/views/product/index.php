<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Product[] $products */

use common\models\Product;
use yii\helpers\Html;

$this->title = 'Mahsulotlar';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-index">

    <div class="mb-3">
        <?= Html::a('<i class="bi bi-plus-lg me-1"></i>Yangi mahsulot', ['create'], ['class' => 'btn btn-success', 'encode' => false]) ?>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead>
                <tr>
                    <th>Nomi</th>
                    <th>Brend</th>
                    <th>Slug</th>
                    <th>Holati</th>
                    <th class="text-end">Amallar</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($products === []): ?>
                    <tr>
                        <td colspan="5" class="text-center text-body-secondary">Mahsulotlar mavjud emas.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <?php
                        $statusLabel = match ($product->status) {
                            Product::STATUS_ACTIVE => '<span class="badge text-bg-success">Faol</span>',
                            Product::STATUS_INACTIVE => '<span class="badge text-bg-secondary">Nofaol</span>',
                            default => '<span class="badge text-bg-danger">O\'chirilgan</span>',
                        };
    ?>
                        <tr>
                            <td><?= Html::encode($product->name) ?></td>
                            <td><?= Html::encode($product->brand->name ?? '—') ?></td>
                            <td><code><?= Html::encode($product->slug) ?></code></td>
                            <td><?= $statusLabel ?></td>
                            <td class="text-end">
                                <?= Html::a('Tahrirlash', ['update', 'id' => $product->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                                <?= Html::a('O\'chirish', ['delete', 'id' => $product->id], [
                                    'class' => 'btn btn-sm btn-outline-danger',
                                    'data' => [
                                        'method' => 'post',
                                        'confirm' => 'Ushbu mahsulotni o\'chirishga ishonchingiz komilmi?',
                                    ],
                                ]) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
