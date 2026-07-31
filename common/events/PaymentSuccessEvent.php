<?php

declare(strict_types=1);

namespace common\events;

use common\models\Order;
use common\models\Payment;

/**
 * Fired on the Order model once a payment provider confirms a transaction. Listeners handle
 * side effects only (SMS, Telegram, audit log) — the status transition itself is applied by
 * PaymentService before the event is triggered.
 */
final class PaymentSuccessEvent extends DomainEvent
{
    public Order $order;

    public Payment $payment;
}
