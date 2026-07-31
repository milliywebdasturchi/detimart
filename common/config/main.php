<?php

declare(strict_types=1);

$params = require __DIR__ . '/params.php';

return [
    'bootstrap' => [
        \common\bootstrap\MailerBootstrap::class,
    ],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    'components' => [
        'cache' => [
            'class' => \yii\redis\Cache::class,
            'redis' => 'redis',
        ],
        'redis' => [
            'class' => \yii\redis\Connection::class,
            'hostname' => $params['redis.hostname'],
            'port' => $params['redis.port'],
            'database' => $params['redis.database'],
            'password' => $params['redis.password'],
        ],
        'queue' => [
            'class' => \yii\queue\redis\Queue::class,
            'redis' => 'redis',
            'channel' => $params['queue.channel'],
        ],
    ],
];
