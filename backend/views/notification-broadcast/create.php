<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var int $customerCount */

use yii\helpers\Html;

$this->title = 'Bildirishnoma yuborish';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="notification-broadcast-create">

    <div class="card" style="max-width: 560px;">
        <div class="card-header"><strong>Barcha mijozlarga bildirishnoma yuborish</strong></div>
        <div class="card-body">
            <p class="small text-body-secondary">
                Xabar hozirda faol <strong><?= $customerCount ?></strong> ta mijozning
                shaxsiy kabinetidagi bildirishnomalar ro'yxatiga qo'shiladi.
            </p>
            <?= Html::beginForm(['create'], 'post') ?>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Sarlavha</label>
                <input type="text" name="title" class="form-control" maxlength="255" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Xabar matni</label>
                <textarea name="message" class="form-control" rows="4" required></textarea>
            </div>
            <?= Html::submitButton('Yuborish', [
                'class' => 'btn btn-primary',
                'data' => ['confirm' => 'Barcha faol mijozlarga bildirishnoma yuborilsinmi?'],
            ]) ?>
            <?= Html::endForm() ?>
        </div>
    </div>

</div>
