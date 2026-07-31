<?php

declare(strict_types=1);

namespace backend\assets;

use yii\bootstrap5\BootstrapIconAsset;
use yii\bootstrap5\BootstrapPluginAsset;
use yii\web\AssetBundle;
use yii\web\YiiAsset;

/**
 * AdminLTE 4 (Bootstrap 5) admin theme, used only by the backend application.
 */
final class AdminLteAsset extends AssetBundle
{
    public $sourcePath = '@vendor/almasaeed2010/adminlte/dist';

    public $css = [
        'css/adminlte.min.css',
    ];

    public $js = [
        'js/adminlte.min.js',
    ];

    public $publishOptions = [
        'only' => [
            'css/adminlte.min.css',
            'js/adminlte.min.js',
        ],
    ];

    public $depends = [
        YiiAsset::class,
        BootstrapPluginAsset::class,
        BootstrapIconAsset::class,
    ];
}
