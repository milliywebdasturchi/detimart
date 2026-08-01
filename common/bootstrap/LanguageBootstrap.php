<?php

declare(strict_types=1);

namespace common\bootstrap;

use yii\base\Application;
use yii\base\BootstrapInterface;
use yii\web\Application as WebApplication;

/**
 * Applies the visitor's chosen language (persisted by {@see \common\helpers\LanguageSwitcher})
 * before any controller runs, in both the frontend and backend web apps.
 */
final class LanguageBootstrap implements BootstrapInterface
{
    public const COOKIE_NAME = 'language';

    public const SUPPORTED_LANGUAGES = ['uz', 'ru'];

    /**
     * @param Application $app Application instance.
     */
    public function bootstrap($app): void
    {
        if (!$app instanceof WebApplication) {
            return;
        }

        $cookie = $app->request->cookies->getValue(self::COOKIE_NAME);

        if (is_string($cookie) && in_array($cookie, self::SUPPORTED_LANGUAGES, true)) {
            $app->language = $cookie;
        }
    }
}
