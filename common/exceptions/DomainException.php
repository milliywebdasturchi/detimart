<?php

declare(strict_types=1);

namespace common\exceptions;

/**
 * A business rule was violated (e.g. OTP rate limit exceeded).
 */
class DomainException extends \RuntimeException
{
}
