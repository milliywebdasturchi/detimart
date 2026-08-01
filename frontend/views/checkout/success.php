<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Order $order */

use yii\helpers\Html;

$this->title = Yii::t('app', 'Buyurtma qabul qilindi');
?>
<div class="checkout-success text-center py-5">
    <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
    <h1 class="h3 mt-3 mb-2"><?= Yii::t('app', 'Rahmat! Buyurtmangiz qabul qilindi') ?></h1>
    <p class="text-body-secondary mb-4">
        <?= Yii::t('app', 'Buyurtma raqami') ?>: <strong><?= Html::encode($order->order_number) ?></strong>
    </p>
    <div class="d-flex justify-content-center gap-2">
        <?= Html::a(Yii::t('app', 'Buyurtmani ko\'rish'), ['/order/view', 'id' => $order->id], ['class' => 'btn btn-outline-secondary']) ?>
        <?= Html::a(Yii::t('app', 'Xaridni davom ettirish'), ['/site/index'], ['class' => 'btn', 'style' => 'background:var(--dm-pink);color:#fff;']) ?>
    </div>
</div>
