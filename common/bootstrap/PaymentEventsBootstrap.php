<?php

declare(strict_types=1);

namespace common\bootstrap;

use common\listeners\PaymentSuccessSmsListener;
use common\models\Payment;
use common\models\Order;
use yii\base\Application;
use yii\base\BootstrapInterface;
use yii\base\Event;

/**
 * Wires domain event listeners so they are registered in every app (frontend callbacks,
 * console queue worker).
 */
final class PaymentEventsBootstrap implements BootstrapInterface
{
    /**
     * @param Application $app Application instance.
     */
    public function bootstrap($app): void
    {
        Event::on(Order::class, Payment::EVENT_PAYMENT_SUCCESS, [PaymentSuccessSmsListener::class, 'handle']);
    }
}
