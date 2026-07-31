<?php

declare(strict_types=1);

namespace common\contracts\Sms;

interface SmsSenderInterface
{
    public function send(string $phone, string $message): bool;
}
