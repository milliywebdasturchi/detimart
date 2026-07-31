<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Brand[] $brands */

use common\models\Brand;
use yii\helpers\Html;

$this->title = 'Brendlar';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="brand-index">

    <div class="mb-3">
        <?= Html::a('<i class="bi bi-plus-lg me-1"></i>Yangi brend', ['create'], ['class' => 'btn btn-success', 'encode' => false]) ?>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead>
                <tr>
                    <th>Nomi</th>
                    <th>Slug</th>
                    <th>Tartib</th>
                    <th>Holati</th>
                    <th class="text-end">Amallar</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($brands === []): ?>
                    <tr>
                        <td colspan="5" class="text-center text-body-secondary">Brendlar mavjud emas.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($brands as $brand): ?>
                        <?php
                        $statusLabel = match ($brand->status) {
                            Brand::STATUS_ACTIVE => '<span class="badge text-bg-success">Faol</span>',
                            Brand::STATUS_INACTIVE => '<span class="badge text-bg-secondary">Nofaol</span>',
                            default => '<span class="badge text-bg-danger">O\'chirilgan</span>',
                        };
    ?>
                        <tr>
                            <td><?= Html::encode($brand->name) ?></td>
                            <td><code><?= Html::encode($brand->slug) ?></code></td>
                            <td><?= $brand->sort_order ?></td>
                            <td><?= $statusLabel ?></td>
                            <td class="text-end">
                                <?= Html::a('Tahrirlash', ['update', 'id' => $brand->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                                <?= Html::a('O\'chirish', ['delete', 'id' => $brand->id], [
                                    'class' => 'btn btn-sm btn-outline-danger',
                                    'data' => [
                                        'method' => 'post',
                                        'confirm' => 'Ushbu brendni o\'chirishga ishonchingiz komilmi?',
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
