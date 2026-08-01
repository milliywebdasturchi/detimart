<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\PromoCode[] $promoCodes */

use common\models\PromoCode;
use yii\helpers\Html;

$this->title = 'Promo kodlar';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="promo-code-index">

    <div class="mb-3">
        <?= Html::a('<i class="bi bi-plus-lg me-1"></i>Yangi promo kod', ['create'], ['class' => 'btn btn-success', 'encode' => false]) ?>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0 align-middle">
                <thead>
                <tr>
                    <th>Kod</th>
                    <th>Chegirma</th>
                    <th>Min. summa</th>
                    <th>Foydalanish</th>
                    <th>Muddati</th>
                    <th>Holati</th>
                    <th class="text-end">Amallar</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($promoCodes === []): ?>
                    <tr>
                        <td colspan="7" class="text-center text-body-secondary">Promo kodlar mavjud emas.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($promoCodes as $promo): ?>
                        <tr>
                            <td><code><?= Html::encode($promo->code) ?></code></td>
                            <td>
                                <?= $promo->discount_type === PromoCode::DISCOUNT_PERCENT
                                    ? Html::encode(rtrim(rtrim($promo->discount_value, '0'), '.')) . '%'
                                    : Html::encode(number_format((float) $promo->discount_value, 0, '.', ' ')) . " so'm" ?>
                            </td>
                            <td><?= Html::encode(number_format((float) $promo->min_order_amount, 0, '.', ' ')) ?> so'm</td>
                            <td>
                                <?= $promo->used_count ?><?= $promo->usage_limit !== null ? ' / ' . $promo->usage_limit : '' ?>
                            </td>
                            <td class="small text-body-secondary">
                                <?= $promo->valid_until !== null ? Yii::$app->formatter->asDatetime($promo->valid_until, 'php:d.m.Y H:i') : 'Cheklanmagan' ?>
                            </td>
                            <td>
                                <?php if ($promo->status === PromoCode::STATUS_ACTIVE): ?>
                                    <span class="badge text-bg-success">Faol</span>
                                <?php else: ?>
                                    <span class="badge text-bg-secondary">Nofaol</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <?= Html::a('Tahrirlash', ['update', 'id' => $promo->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                                <?= Html::a('O\'chirish', ['delete', 'id' => $promo->id], [
                                    'class' => 'btn btn-sm btn-outline-danger',
                                    'data' => [
                                        'method' => 'post',
                                        'confirm' => 'Ushbu promo kodni o\'chirishga ishonchingiz komilmi?',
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
