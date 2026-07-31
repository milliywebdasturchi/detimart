<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\services\Payment\PaymentProviderRegistry;
use Yii;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\Response;

/**
 * Webhook endpoints the payment gateways call directly (server-to-server), never a browser —
 * no CSRF token, no Yii user session, authenticity is verified by each provider's own
 * signature/auth scheme instead.
 */
final class PaymentController extends Controller
{
    public $enableCsrfValidation = false;

    public function __construct(
        $id,
        $module,
        private readonly PaymentProviderRegistry $paymentProviderRegistry,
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
                    'click' => ['post'],
                    'payme' => ['post'],
                    'paynet' => ['post'],
                ],
            ],
        ];
    }

    public function actionClick(): Response
    {
        $provider = $this->paymentProviderRegistry->get('click');
        $result = $provider->handleCallback(Yii::$app->request->bodyParams);

        return $this->asJson($result);
    }

    public function actionPayme(): Response
    {
        $provider = $this->paymentProviderRegistry->get('payme');
        $request = $this->readJsonRpcRequest();
        $request['_auth'] = Yii::$app->request->headers->get('Authorization');

        return $this->asJson($provider->handleCallback($request));
    }

    public function actionPaynet(): Response
    {
        $provider = $this->paymentProviderRegistry->get('paynet');
        $request = $this->readJsonRpcRequest();

        return $this->asJson($provider->handleCallback($request));
    }

    /**
     * @return array<string, mixed>
     */
    private function readJsonRpcRequest(): array
    {
        $decoded = json_decode(Yii::$app->request->getRawBody(), true);

        return is_array($decoded) ? $decoded : [];
    }
}
