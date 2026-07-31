<?php

declare(strict_types=1);

namespace common\services\Payment;

use common\contracts\Payment\PaymentProviderInterface;
use common\exceptions\PaymentException;
use common\models\Payment;
use common\services\Payment\Providers\ClickPaymentProvider;
use common\services\Payment\Providers\PaymePaymentProvider;
use common\services\Payment\Providers\PaynetPaymentProvider;
use Yii;

/**
 * Resolves the provider instance for an online payment method code. Kept separate from
 * PaymentService (which providers themselves depend on) to avoid a circular dependency.
 */
final class PaymentProviderRegistry
{
    public function get(string $code): PaymentProviderInterface
    {
        $class = match ($code) {
            Payment::PROVIDER_CLICK => ClickPaymentProvider::class,
            Payment::PROVIDER_PAYME => PaymePaymentProvider::class,
            Payment::PROVIDER_PAYNET => PaynetPaymentProvider::class,
            default => throw new PaymentException("Noma'lum to'lov provayderi: {$code}"),
        };

        /** @var PaymentProviderInterface $provider */
        $provider = Yii::createObject($class);

        return $provider;
    }
}
