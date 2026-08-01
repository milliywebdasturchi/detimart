<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Excel (CSV) import';
$this->params['breadcrumbs'][] = ['label' => 'Ombor', 'url' => ['/warehouse/index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="warehouse-import">

    <div class="card" style="max-width: 560px;">
        <div class="card-header"><strong>Ombor qoldig'ini CSV orqali yangilash</strong></div>
        <div class="card-body">
            <p class="small text-body-secondary">
                Fayl ustunlari: <code>sku,quantity,type,comment</code> — <code>type</code> ustuni
                <code>in</code> (kirim) yoki <code>out</code> (chiqim) bo'lishi kerak. <code>comment</code> ixtiyoriy.
                Fayl Excel'da saqlaganda "CSV (comma delimited)" formatini tanlang.
            </p>
            <?= Html::beginForm(['import'], 'post', ['enctype' => 'multipart/form-data']) ?>
            <div class="mb-3">
                <input type="file" name="file" accept=".csv" class="form-control" required>
            </div>
            <?= Html::submitButton('Yuklash', ['class' => 'btn btn-primary']) ?>
            <?= Html::endForm() ?>
        </div>
    </div>

</div>
