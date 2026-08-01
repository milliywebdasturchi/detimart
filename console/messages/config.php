<?php

declare(strict_types=1);

return [
    'sourcePath' => dirname(__DIR__, 2),
    'languages' => ['ru'],
    'translator' => ['Yii::t', '::t'],
    'sort' => true,
    'removeUnused' => false,
    'markUnused' => false,
    'only' => ['*.php'],
    'except' => [
        '.*',
        '/.*',
        '/vendor',
        '/tests',
        '/runtime',
        '/messages',
        '/console/migrations',
        '/environments',
        '/BaseYii.php',
    ],
    'format' => 'db',
    'db' => 'db',
    'sourceMessageTable' => '{{%source_message}}',
    'messageTable' => '{{%message}}',
];
