<?php

declare(strict_types=1);

namespace frontend\models;

use common\models\Order;
use Yii;
use yii\base\Model;

final class CheckoutForm extends Model
{
    public string $fullName = '';

    public string $phone = '';

    public string $region = '';

    public string $addressLine = '';

    public string $deliveryType = Order::DELIVERY_COURIER;

    public string $paymentMethod = Order::PAYMENT_CASH;

    public string $comment = '';

    public bool $saveAddress = true;

    public string $promoCode = '';

    public function rules(): array
    {
        return [
            [['fullName', 'phone', 'region', 'addressLine', 'deliveryType', 'paymentMethod'], 'required'],
            ['fullName', 'string', 'max' => 255],
            ['phone', 'match', 'pattern' => '/^998[0-9]{9}$/', 'message' => Yii::t('app', 'Telefon raqami noto\'g\'ri. Namuna: 998901234567')],
            ['region', 'string', 'max' => 255],
            ['addressLine', 'string'],
            ['deliveryType', 'in', 'range' => [Order::DELIVERY_COURIER, Order::DELIVERY_PICKUP]],
            ['paymentMethod', 'in', 'range' => [
                Order::PAYMENT_CLICK, Order::PAYMENT_PAYME, Order::PAYMENT_PAYNET, Order::PAYMENT_CASH,
            ]],
            ['comment', 'string'],
            ['saveAddress', 'boolean'],
            ['promoCode', 'string', 'max' => 50],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'fullName' => Yii::t('app', 'F.I.Sh.'),
            'phone' => Yii::t('app', 'Telefon raqami'),
            'region' => Yii::t('app', 'Viloyat / shahar'),
            'addressLine' => Yii::t('app', 'Manzil'),
            'deliveryType' => Yii::t('app', 'Yetkazib berish turi'),
            'paymentMethod' => Yii::t('app', 'To\'lov usuli'),
            'comment' => Yii::t('app', 'Izoh'),
            'saveAddress' => Yii::t('app', 'Manzilni keyingi safar uchun saqlash'),
            'promoCode' => Yii::t('app', 'Promo kod (ixtiyoriy)'),
        ];
    }
}
