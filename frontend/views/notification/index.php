<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Notification[] $notifications */

use yii\helpers\Html;

$this->title = Yii::t('app', 'Bildirishnomalar');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="notification-index">

    <?= $this->render('//layouts/_cabinetNav') ?>

    <?php if ($notifications !== []): ?>
        <div class="d-flex justify-content-end mb-2">
            <?= Html::beginForm(['mark-all-read'], 'post') ?>
            <?= Html::submitButton(Yii::t('app', 'Barchasini o\'qilgan deb belgilash'), ['class' => 'btn btn-sm btn-outline-secondary']) ?>
            <?= Html::endForm() ?>
        </div>
    <?php endif; ?>

    <?php if ($notifications === []): ?>
        <p class="text-body-secondary"><?= Yii::t('app', 'Hozircha bildirishnomalar yo\'q.') ?></p>
    <?php else: ?>
        <div class="list-group">
            <?php foreach ($notifications as $notification): ?>
                <div class="list-group-item <?= $notification->is_read ? '' : 'list-group-item-light border-start border-4 border-primary' ?>">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <div class="fw-semibold"><?= Html::encode($notification->title) ?></div>
                            <div class="small text-body-secondary"><?= Html::encode($notification->message) ?></div>
                            <div class="small text-body-secondary mt-1"><?= Yii::$app->formatter->asDatetime($notification->created_at, 'php:d.m.Y H:i') ?></div>
                        </div>
                        <?php if (!$notification->is_read): ?>
                            <?= Html::beginForm(['mark-read', 'id' => $notification->id], 'post') ?>
                            <?= Html::submitButton(Yii::t('app', 'O\'qilgan deb belgilash'), ['class' => 'btn btn-sm btn-outline-primary text-nowrap']) ?>
                            <?= Html::endForm() ?>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>
