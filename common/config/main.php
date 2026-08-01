<?php

declare(strict_types=1);

$params = require __DIR__ . '/params.php';

return [
    // The app is Uzbekistan-only: admin-entered dates (banner/blog/sale scheduling) and every
    // displayed timestamp should read in local time, not the server OS's UTC default.
    'timeZone' => 'Asia/Tashkent',
    'sourceLanguage' => 'uz',
    'bootstrap' => [
        \common\bootstrap\MailerBootstrap::class,
        \common\bootstrap\PaymentEventsBootstrap::class,
        \common\bootstrap\LanguageBootstrap::class,
    ],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    'container' => [
        'singletons' => [
            \common\contracts\Sms\SmsSenderInterface::class => \common\services\Sms\LogSmsSender::class,
        ],
    ],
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
        'authManager' => [
            'class' => \yii\rbac\DbManager::class,
        ],
        'i18n' => [
            'translations' => [
                'app' => [
                    'class' => \yii\i18n\DbMessageSource::class,
                    'sourceLanguage' => 'uz',
                    'enableCaching' => true,
                    'cachingDuration' => 86400,
                ],
            ],
        ],
    ],
];
