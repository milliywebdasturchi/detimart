<?php

declare(strict_types=1);

namespace common\services\Auth;

use common\models\LoginHistory;
use common\services\Service;
use Yii;
use yii\web\Application as WebApplication;

/**
 * Records every login attempt (storefront phone OTP and backend username+password) for the
 * security log the skill requires.
 */
final class LoginHistoryService extends Service
{
    public function record(?int $userId, ?string $phone, ?string $username, bool $success): void
    {
        if (!Yii::$app instanceof WebApplication) {
            return;
        }

        $history = new LoginHistory();
        $history->user_id = $userId;
        $history->phone = $phone;
        $history->username = $username;
        $history->ip = Yii::$app->request->userIP ?? '0.0.0.0';
        $history->user_agent = Yii::$app->request->userAgent;
        $history->is_success = $success;
        $history->created_at = time();
        $history->save(false);
    }
}
