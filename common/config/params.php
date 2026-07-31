<?php

declare(strict_types=1);

return [
    'adminEmail' => 'admin@example.com',
    'supportEmail' => 'support@example.com',
    'senderEmail' => 'noreply@example.com',
    'senderName' => 'Example.com mailer',
    'user.passwordResetTokenExpire' => 3600,
    'user.passwordMinLength' => 8,

    'redis.hostname' => 'localhost',
    'redis.port' => 6379,
    'redis.database' => 0,
    'redis.password' => null,

    'queue.channel' => 'queue',
];
