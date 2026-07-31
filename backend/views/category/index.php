<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Category[] $categories */

use common\models\Category;
use yii\helpers\Html;

$this->title = 'Kategoriyalar';
$this->params['breadcrumbs'][] = $this->title;

$byParent = [];
foreach ($categories as $category) {
    $byParent[$category->parent_id ?? 0][] = $category;
}

/**
 * @param Category[] $categories
 */
$renderRows = function (array $byParent, int $parentId, int $depth) use (&$renderRows): void {
    foreach ($byParent[$parentId] ?? [] as $category) {
        $statusLabel = match ($category->status) {
            Category::STATUS_ACTIVE => '<span class="badge text-bg-success">Faol</span>',
            Category::STATUS_INACTIVE => '<span class="badge text-bg-secondary">Nofaol</span>',
            default => '<span class="badge text-bg-danger">O\'chirilgan</span>',
        };
        ?>
        <tr>
            <td><?= str_repeat('&mdash; ', $depth) ?><?= Html::encode($category->name) ?></td>
            <td><code><?= Html::encode($category->slug) ?></code></td>
            <td><?= $category->sort_order ?></td>
            <td><?= $statusLabel ?></td>
            <td class="text-end">
                <?= Html::a('Tahrirlash', ['update', 'id' => $category->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                <?= Html::a('O\'chirish', ['delete', 'id' => $category->id], [
                    'class' => 'btn btn-sm btn-outline-danger',
                    'data' => [
                        'method' => 'post',
                        'confirm' => 'Ushbu kategoriyani o\'chirishga ishonchingiz komilmi?',
                    ],
                ]) ?>
            </td>
        </tr>
        <?php
        $renderRows($byParent, $category->id, $depth + 1);
    }
};
?>
<div class="category-index">

    <div class="mb-3">
        <?= Html::a('<i class="bi bi-plus-lg me-1"></i>Yangi kategoriya', ['create'], ['class' => 'btn btn-success', 'encode' => false]) ?>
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
                <?php if ($categories === []): ?>
                    <tr>
                        <td colspan="5" class="text-center text-body-secondary">Kategoriyalar mavjud emas.</td>
                    </tr>
                <?php else: ?>
                    <?php $renderRows($byParent, 0, 0); ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
