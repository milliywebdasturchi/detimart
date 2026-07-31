<?php

declare(strict_types=1);

namespace common\dto;

/**
 * Base data-transfer object used to move data across layer boundaries
 * (Checkout, Payment, API, Import/Export) without exposing ActiveRecord models.
 */
abstract class Dto
{
    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
