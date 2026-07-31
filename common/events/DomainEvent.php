<?php

declare(strict_types=1);

namespace common\events;

use yii\base\Event;

/**
 * Base class for domain events (e.g. OrderCreated, PaymentSuccess) fired by a Service
 * and handled by Listeners registered in a module's bootstrap class.
 */
abstract class DomainEvent extends Event
{
}
