<?php

declare(strict_types=1);

namespace backend\assets;

use yii\web\AssetBundle;

/**
 * Small overrides on top of {@see AdminLteAsset} (Yii2 widget helper classes: grid sorting
 * icons, form hints, error pages). The color-mode toggle is AdminLTE's own — the shared
 * frontend/backend {@see \common\assets\ColorModeAsset} is not used here.
 */
class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/site.css',
    ];
    public $depends = [
        AdminLteAsset::class,
    ];
}
