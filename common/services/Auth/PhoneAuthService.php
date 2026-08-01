<?php

declare(strict_types=1);

namespace common\services\Auth;

use common\exceptions\ValidationException;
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
        private readonly LoginHistoryService $loginHistoryService,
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
            $this->loginHistoryService->record(null, $phone, null, false);

            throw new ValidationException(Yii::t('app', 'Kod noto\'g\'ri yoki muddati tugagan.'));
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
        $this->loginHistoryService->record($user->getId(), $phone, null, true);

        if ($guestSessionId !== null) {
            $this->cartService->mergeGuestCartIntoUser($guestSessionId, $user->getId());
        }

        return $user;
    }
}
