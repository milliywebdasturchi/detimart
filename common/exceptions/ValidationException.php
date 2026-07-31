<?php

declare(strict_types=1);

namespace common\exceptions;

/**
 * User-supplied input failed a business validation rule (e.g. wrong OTP code).
 */
class ValidationException extends \RuntimeException
{
}
