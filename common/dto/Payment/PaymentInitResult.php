<?php

declare(strict_types=1);

namespace common\dto\Payment;

use common\dto\Dto;
use common\models\Payment;

/**
 * Returned by PaymentService::initiate() to the controller: the created Payment row plus
 * the URL the customer must be redirected to in order to complete it.
 */
final class PaymentInitResult extends Dto
{
    public function __construct(
        public readonly Payment $payment,
        public readonly string $redirectUrl,
    ) {
    }
}
