<?php

declare(strict_types=1);

namespace common\exceptions;

/**
 * A payment provider rejected a request or a callback failed validation (e.g. bad signature,
 * amount mismatch, unknown transaction).
 */
class PaymentException extends DomainException
{
}
