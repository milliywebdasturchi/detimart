<?php

declare(strict_types=1);

namespace common\services\Auth;

use common\exceptions\ValidationException;
use common\models\LoginHistory;
use common\models\User;
use common\repositories\UserRepository;
use common\services\Service;
use common\services\Shop\CartService;
use Yii;
use yii\web\Application as WebApplication;

/**
 * Registration and login for storefront customers via phone-number OTP.
 *
 * Admin/backend authentication keeps the existing username+password {@see \common\models\LoginForm}.
 */
final class PhoneAuthService extends Service
{
    private const CUSTOMER_ROLE = 'customer';

    public function __construct(
        private readonly OtpService $otpService,
        private readonly UserRepository $userRepository,
        private readonly CartService $cartService,
        $config = [],
    ) {
        parent::__construct($config);
    }

    public function requestCode(string $phone): void
    {
        $this->otpService->requestCode($phone);
    }

    public function loginByCode(string $phone, string $code): User
    {
        if (!$this->otpService->verifyCode($phone, $code)) {
            $this->recordLoginHistory(null, $phone, false);

            throw new ValidationException('Kod noto\'g\'ri yoki muddati tugagan.');
        }

        $user = $this->userRepository->findByPhone($phone);

        if ($user === null) {
            $user = $this->userRepository->createCustomerByPhone($phone);
            Yii::$app->authManager->assign(
                Yii::$app->authManager->getRole(self::CUSTOMER_ROLE),
                $user->getId(),
            );
        }

        $guestSessionId = null;
        if (Yii::$app instanceof WebApplication) {
            Yii::$app->session->open();
            $guestSessionId = Yii::$app->session->id;
        }

        Yii::$app->user->login($user);
        $this->recordLoginHistory($user->getId(), $phone, true);

        if ($guestSessionId !== null) {
            $this->cartService->mergeGuestCartIntoUser($guestSessionId, $user->getId());
        }

        return $user;
    }

    private function recordLoginHistory(?int $userId, string $phone, bool $success): void
    {
        if (!Yii::$app instanceof WebApplication) {
            return;
        }

        $history = new LoginHistory();
        $history->user_id = $userId;
        $history->phone = $phone;
        $history->ip = Yii::$app->request->userIP ?? '0.0.0.0';
        $history->user_agent = Yii::$app->request->userAgent;
        $history->is_success = $success;
        $history->created_at = time();
        $history->save(false);
    }
}
