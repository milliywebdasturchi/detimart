<?php

declare(strict_types=1);

namespace common\listeners;

use common\events\PaymentSuccessEvent;
use common\jobs\SendSmsJob;
use Yii;

/**
 * Notifies the customer by SMS once their online payment is confirmed.
 */
final class PaymentSuccessSmsListener
{
    public static function handle(PaymentSuccessEvent $event): void
    {
        /** @var \yii\queue\redis\Queue $queue */
        $queue = Yii::$app->get('queue');
        $queue->push(new SendSmsJob([
            'phone' => $event->order->phone,
            'message' => "DETIMART: {$event->order->order_number} buyurtmangiz uchun to'lov qabul qilindi.",
        ]));
    }
}
