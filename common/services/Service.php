<?php

declare(strict_types=1);

namespace common\services;

use yii\base\Component;

/**
 * Base class for the business-logic layer.
 *
 * Controllers stay thin and delegate to a Service; a Service orchestrates Repositories,
 * fires domain Events and never talks to the database directly.
 */
abstract class Service extends Component
{
}
