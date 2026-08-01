<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\StockMovement[] $entries */
/** @var yii\data\Pagination $pagination */
/** @var common\models\ProductVariant|null $variant */

use common\models\StockMovement;
use yii\helpers\Html;
use yii\widgets\LinkPager;

$this->title = $variant !== null ? 'Ombor tarixi: ' . $variant->product->name : 'Ombor tarixi';
$this->params['breadcrumbs'][] = ['label' => 'Ombor', 'url' => ['/warehouse/index']];
$this->params['breadcrumbs'][] = 'Tarix';
?>
<div class="warehouse-movements">

    <?php if ($variant !== null): ?>
        <?= Html::a('&larr; Barcha harakatlar', ['/warehouse/movements'], ['class' => 'd-inline-block mb-3', 'encode' => false]) ?>
    <?php endif; ?>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th>Sana</th>
                    <th>Mahsulot</th>
                    <th>Turi</th>
                    <th>Sabab</th>
                    <th>Miqdor</th>
                    <th>Qoldiq</th>
                    <th>Admin</th>
                    <th>Izoh</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($entries === []): ?>
                    <tr>
                        <td colspan="8" class="text-center text-body-secondary">Yozuvlar mavjud emas.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($entries as $entry): ?>
                        <tr>
                            <td><?= Yii::$app->formatter->asDatetime($entry->created_at, 'php:d.m.Y H:i') ?></td>
                            <td><?= Html::encode($entry->productVariant->product->name) ?></td>
                            <td>
                                <span class="badge <?= $entry->type === StockMovement::TYPE_IN ? 'text-bg-success' : 'text-bg-danger' ?>">
                                    <?= Html::encode($entry->getTypeLabel()) ?>
                                </span>
                            </td>
                            <td><?= Html::encode($entry->getReasonLabel()) ?></td>
                            <td><?= $entry->type === StockMovement::TYPE_IN ? '+' : '-' ?><?= $entry->quantity ?></td>
                            <td><?= $entry->balance_after ?></td>
                            <td>
                                <?php if ($entry->author !== null): ?>
                                    <?= Html::encode($entry->author->username ?? $entry->author->phone) ?>
                                <?php else: ?>
                                    <span class="text-body-secondary">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="small text-body-secondary"><?= Html::encode($entry->comment ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?= LinkPager::widget(['pagination' => $pagination]) ?>

</div>
