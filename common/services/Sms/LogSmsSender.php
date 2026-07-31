<?php

declare(strict_types=1);

namespace common\services\Sms;

use common\contracts\Sms\SmsSenderInterface;
use Yii;

/**
 * Development fallback: writes the message to the `sms` log channel instead of dispatching it.
 *
 * Swap the `SmsSenderInterface` DI binding for a real gateway adapter (e.g. Eskiz.uz, Play Mobitel)
 * once provider credentials are available.
 */
final class LogSmsSender implements SmsSenderInterface
{
    public function send(string $phone, string $message): bool
    {
        Yii::info(sprintf('SMS to %s: %s', $phone, $message), 'sms');

        return true;
    }
}
