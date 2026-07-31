<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\exceptions\DomainException;
use common\exceptions\ValidationException;
use common\services\Auth\PhoneAuthService;
use frontend\models\PhoneRequestForm;
use frontend\models\PhoneVerifyForm;
use Yii;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\Response;

/**
 * Phone-OTP login for storefront customers.
 */
final class AuthController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly PhoneAuthService $phoneAuthService,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'request-code' => ['get', 'post'],
                    'verify-code' => ['get', 'post'],
                ],
            ],
        ];
    }

    public function actionRequestCode(): string|Response
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new PhoneRequestForm();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            try {
                $this->phoneAuthService->requestCode($model->phone);

                return $this->redirect(['verify-code', 'phone' => $model->phone]);
            } catch (DomainException $e) {
                $model->addError('phone', $e->getMessage());
            }
        }

        return $this->render('request-code', ['model' => $model]);
    }

    public function actionVerifyCode(string $phone = ''): string|Response
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new PhoneVerifyForm();
        $model->phone = $phone;

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            try {
                $this->phoneAuthService->loginByCode($model->phone, $model->code);

                return $this->goHome();
            } catch (ValidationException | DomainException $e) {
                $model->addError('code', $e->getMessage());
            }
        }

        return $this->render('verify-code', ['model' => $model]);
    }
}
