<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\ProductVariant $variant */
/** @var string $type */
/** @var string[] $reasons */

use common\models\StockMovement;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$isIn = $type === StockMovement::TYPE_IN;
$this->title = ($isIn ? 'Kirim: ' : 'Chiqim: ') . $variant->product->name;
$this->params['breadcrumbs'][] = ['label' => 'Ombor', 'url' => ['/warehouse/index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="warehouse-movement-form">

    <div class="card" style="max-width: 480px;">
        <div class="card-header">
            <strong><?= Html::encode($variant->product->name) ?></strong>
            <div class="small text-body-secondary">SKU: <?= Html::encode($variant->sku ?? '—') ?> · Joriy qoldiq: <?= $variant->stock_quantity ?> dona</div>
        </div>
        <div class="card-body">
            <?php ActiveForm::begin(); ?>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Miqdor</label>
                <input type="number" name="quantity" class="form-control" min="1" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Sabab</label>
                <select name="reason" class="form-select">
                    <?php foreach ($reasons as $reason): ?>
                        <option value="<?= $reason ?>"><?= Html::encode(StockMovement::reasonLabel($reason)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Izoh (ixtiyoriy)</label>
                <textarea name="comment" class="form-control" rows="2"></textarea>
            </div>
            <?= Html::submitButton($isIn ? 'Kirimni saqlash' : 'Chiqimni saqlash', [
                'class' => 'btn ' . ($isIn ? 'btn-success' : 'btn-danger') . ' w-100',
            ]) ?>
            <?php ActiveForm::end(); ?>
        </div>
    </div>

</div>
