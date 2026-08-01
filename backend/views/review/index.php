<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Review[] $reviews */
/** @var yii\data\Pagination $pagination */
/** @var int|null $currentStatus */

use common\models\Review;
use yii\helpers\Html;
use yii\widgets\LinkPager;

$this->title = 'Sharhlar';
$this->params['breadcrumbs'][] = $this->title;

$filters = [
    ['label' => 'Kutilmoqda', 'value' => (string) Review::STATUS_PENDING],
    ['label' => 'Tasdiqlangan', 'value' => (string) Review::STATUS_APPROVED],
    ['label' => 'Rad etilgan', 'value' => (string) Review::STATUS_REJECTED],
    ['label' => 'Barchasi', 'value' => 'all'],
];
?>
<div class="review-index">

    <div class="mb-3 d-flex flex-wrap gap-2">
        <?php foreach ($filters as $filter): ?>
            <?php $isCurrent = ($currentStatus === null && $filter['value'] === 'all')
                || (string) $currentStatus === $filter['value']; ?>
            <?= Html::a($filter['label'], ['index', 'status' => $filter['value']], [
                'class' => 'btn btn-sm ' . ($isCurrent ? 'btn-primary' : 'btn-outline-secondary'),
            ]) ?>
        <?php endforeach; ?>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th>Mahsulot</th>
                    <th>Foydalanuvchi</th>
                    <th>Baho</th>
                    <th>Sharh</th>
                    <th>Sana</th>
                    <th>Holati</th>
                    <th class="text-end">Amallar</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($reviews === []): ?>
                    <tr>
                        <td colspan="7" class="text-center text-body-secondary">Sharhlar mavjud emas.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($reviews as $review): ?>
                        <tr>
                            <td><?= Html::encode($review->product->name) ?></td>
                            <td>
                                <?= Html::encode($review->user->full_name ?? $review->user->phone) ?>
                                <?php if ($review->isVerifiedPurchase()): ?>
                                    <span class="badge text-bg-success">Xarid qilgan</span>
                                <?php endif; ?>
                            </td>
                            <td><?= str_repeat('★', $review->rating) ?></td>
                            <td class="small" style="max-width: 300px;"><?= Html::encode($review->comment) ?></td>
                            <td class="small text-body-secondary"><?= Yii::$app->formatter->asDatetime($review->created_at, 'php:d.m.Y H:i') ?></td>
                            <td>
                                <?php
                                $badgeClass = match ($review->status) {
                                    Review::STATUS_APPROVED => 'text-bg-success',
                                    Review::STATUS_REJECTED => 'text-bg-danger',
                                    default => 'text-bg-warning',
                                };
    ?>
                                <span class="badge <?= $badgeClass ?>"><?= Html::encode($review->getStatusLabel()) ?></span>
                            </td>
                            <td class="text-end text-nowrap">
                                <?php if ($review->status !== Review::STATUS_APPROVED): ?>
                                    <?= Html::a('Tasdiqlash', ['approve', 'id' => $review->id], ['class' => 'btn btn-sm btn-outline-success', 'data' => ['method' => 'post']]) ?>
                                <?php endif; ?>
                                <?php if ($review->status !== Review::STATUS_REJECTED): ?>
                                    <?= Html::a('Rad etish', ['reject', 'id' => $review->id], ['class' => 'btn btn-sm btn-outline-warning', 'data' => ['method' => 'post']]) ?>
                                <?php endif; ?>
                                <?= Html::a('O\'chirish', ['delete', 'id' => $review->id], [
                                    'class' => 'btn btn-sm btn-outline-danger',
                                    'data' => ['method' => 'post', 'confirm' => 'Ushbu sharhni o\'chirishga ishonchingiz komilmi?'],
                                ]) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?= LinkPager::widget(['pagination' => $pagination]) ?>

</div>
