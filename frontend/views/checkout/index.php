<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var frontend\models\CheckoutForm $model */
/** @var common\models\Cart $cart */
/** @var float $total */
/** @var common\models\CustomerAddress[] $addresses */

use common\models\Order;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Json;

$this->title = Yii::t('app', 'Buyurtmani rasmiylashtirish');
$this->params['breadcrumbs'][] = $this->title;

$addressMap = [];
foreach ($addresses as $address) {
    $addressMap[$address->id] = [
        'fullName' => $address->full_name,
        'phone' => $address->phone,
        'region' => $address->region,
        'addressLine' => $address->address_line,
    ];
}

$this->registerJs('
    document.getElementById("checkout-saved-address")?.addEventListener("change", function (e) {
        var data = ' . Json::encode($addressMap) . '[e.target.value];
        if (!data) { return; }
        document.getElementById("checkoutform-fullname").value = data.fullName;
        document.getElementById("checkoutform-phone").value = data.phone;
        document.getElementById("checkoutform-region").value = data.region;
        document.getElementById("checkoutform-addressline").value = data.addressLine;
    });
');
?>
<div class="checkout-index">

    <h1 class="h3 mb-4"><?= Html::encode($this->title) ?></h1>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body">
                    <?php $form = ActiveForm::begin(['id' => 'checkout-form', 'action' => ['/checkout/place']]); ?>

                    <?php if ($addresses !== []): ?>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small" for="checkout-saved-address"><?= Yii::t('app', 'Saqlangan manzil') ?></label>
                            <select class="form-select" id="checkout-saved-address">
                                <option value="">— <?= Yii::t('app', 'Yangi manzil kiritish') ?> —</option>
                                <?php foreach ($addresses as $address): ?>
                                    <option value="<?= $address->id ?>">
                                        <?= Html::encode($address->title ?: $address->region) ?> —
                                        <?= Html::encode($address->address_line) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <hr>
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'fullName')->textInput(['maxlength' => true]) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($model, 'phone')->textInput(['maxlength' => true, 'placeholder' => '998901234567']) ?>
                        </div>
                    </div>
                    <?= $form->field($model, 'region')->textInput(['maxlength' => true, 'placeholder' => Yii::t('app', 'Toshkent sh.')]) ?>
                    <?= $form->field($model, 'addressLine')->textarea(['rows' => 3]) ?>

                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'deliveryType')->dropDownList([
                                Order::DELIVERY_COURIER => Yii::t('app', 'Kuryer orqali yetkazib berish'),
                                Order::DELIVERY_PICKUP => Yii::t('app', 'Do\'kondan olib ketish'),
                            ]) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($model, 'paymentMethod')->dropDownList([
                                Order::PAYMENT_CASH => Yii::t('app', 'Naqd pul'),
                                Order::PAYMENT_CLICK => 'Click',
                                Order::PAYMENT_PAYME => 'Payme',
                                Order::PAYMENT_PAYNET => 'Paynet',
                            ]) ?>
                        </div>
                    </div>

                    <?= $form->field($model, 'comment')->textarea(['rows' => 2, 'placeholder' => Yii::t('app', 'Kuryer uchun izoh (ixtiyoriy)')]) ?>
                    <?= $form->field($model, 'promoCode')->textInput(['maxlength' => true, 'placeholder' => Yii::t('app', 'Bo\'lsa, promo kodni kiriting')]) ?>
                    <?= $form->field($model, 'saveAddress')->checkbox() ?>

                    <div class="d-grid mt-3">
                        <?= Html::submitButton(Yii::t('app', 'Buyurtmani tasdiqlash'), [
                            'class' => 'btn btn-lg',
                            'style' => 'background:var(--dm-pink);color:#fff;',
                        ]) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card">
                <div class="card-header"><strong><?= Yii::t('app', 'Savat xulosasi') ?></strong></div>
                <div class="card-body">
                    <?php foreach ($cart->items as $item): ?>
                        <div class="d-flex justify-content-between small mb-2">
                            <span>
                                <?= Html::encode($item->productVariant->product->name) ?>
                                <span class="text-body-secondary">&times; <?= $item->quantity ?></span>
                            </span>
                            <span><?= Html::encode(number_format($item->getLineTotal(), 0, '.', ' ')) ?> <?= Yii::t('app', 'so\'m') ?></span>
                        </div>
                    <?php endforeach; ?>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span><?= Yii::t('app', 'Jami') ?></span>
                        <span><?= Html::encode(number_format($total, 0, '.', ' ')) ?> <?= Yii::t('app', 'so\'m') ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
