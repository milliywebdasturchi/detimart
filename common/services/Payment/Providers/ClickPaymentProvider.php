<?php

declare(strict_types=1);

namespace common\services\Payment\Providers;

use common\contracts\Payment\PaymentProviderInterface;
use common\models\Payment;
use common\models\PaymentLog;
use common\services\Payment\PaymentService;
use Yii;
use yii\helpers\Url;

/**
 * Click Shop API v2 (https://docs.click.uz). Two callback actions share one endpoint:
 * action=0 (Prepare) reserves the transaction, action=1 (Complete) confirms payment.
 *
 * NOTE: merchant credentials in params.php are empty placeholders — this needs to be
 * verified against Click's merchant cabinet sandbox before going live, same as the SMS
 * gateway gap flagged earlier.
 */
final class ClickPaymentProvider implements PaymentProviderInterface
{
    private const ACTION_PREPARE = 0;
    private const ACTION_COMPLETE = 1;

    private const ERROR_SUCCESS = 0;
    private const ERROR_SIGN_FAILED = -1;
    private const ERROR_AMOUNT_MISMATCH = -2;
    private const ERROR_ACTION_NOT_FOUND = -3;
    private const ERROR_ALREADY_PAID = -4;
    private const ERROR_TRANSACTION_NOT_FOUND = -6;
    private const ERROR_TRANSACTION_CANCELLED = -9;

    public function __construct(
        private readonly PaymentService $paymentService,
    ) {
    }

    public function getCode(): string
    {
        return Payment::PROVIDER_CLICK;
    }

    public function buildRedirectUrl(Payment $payment): string
    {
        $params = Yii::$app->params;

        return 'https://my.click.uz/services/pay?' . http_build_query([
            'service_id' => $params['payment.click.serviceId'],
            'merchant_id' => $params['payment.click.merchantId'],
            'amount' => $payment->amount,
            'transaction_param' => $payment->order_id,
            'return_url' => Url::to(['/checkout/success', 'orderNumber' => $payment->order->order_number], true),
        ]);
    }

    public function handleCallback(array $request): array
    {
        $this->paymentService->log(null, $this->getCode(), PaymentLog::DIRECTION_IN, 'callback', $request);

        $clickTransId = (string) ($request['click_trans_id'] ?? '');
        $merchantTransId = (string) ($request['merchant_trans_id'] ?? '');
        $action = (int) ($request['action'] ?? -1);
        $amount = (float) ($request['amount'] ?? 0);

        if (!$this->isSignatureValid($request)) {
            return $this->errorResponse($clickTransId, $merchantTransId, self::ERROR_SIGN_FAILED, 'Sign check failed');
        }

        $payment = $this->paymentService->findLatestPendingByOrder((int) $merchantTransId)
            ?? $this->paymentService->findByProviderTransactionId($this->getCode(), $clickTransId);

        if ($payment === null) {
            return $this->errorResponse($clickTransId, $merchantTransId, self::ERROR_TRANSACTION_NOT_FOUND, 'Transaction not found');
        }

        if ((float) $payment->amount !== $amount) {
            return $this->errorResponse($clickTransId, $merchantTransId, self::ERROR_AMOUNT_MISMATCH, 'Incorrect amount');
        }

        if ($payment->status === Payment::STATUS_PAID && $action === self::ACTION_COMPLETE) {
            return $this->errorResponse($clickTransId, $merchantTransId, self::ERROR_ALREADY_PAID, 'Already paid');
        }

        if ($payment->status === Payment::STATUS_FAILED || $payment->status === Payment::STATUS_CANCELLED) {
            return $this->errorResponse($clickTransId, $merchantTransId, self::ERROR_TRANSACTION_CANCELLED, 'Transaction cancelled');
        }

        return match ($action) {
            self::ACTION_PREPARE => $this->prepare($payment, $clickTransId, $merchantTransId),
            self::ACTION_COMPLETE => $this->complete($payment, $clickTransId, $merchantTransId, $request),
            default => $this->errorResponse($clickTransId, $merchantTransId, self::ERROR_ACTION_NOT_FOUND, 'Action not found'),
        };
    }

    private function prepare(Payment $payment, string $clickTransId, string $merchantTransId): array
    {
        $this->paymentService->attachProviderTransactionId($payment, $clickTransId);

        return [
            'click_trans_id' => $clickTransId,
            'merchant_trans_id' => $merchantTransId,
            'merchant_prepare_id' => $payment->id,
            'error' => self::ERROR_SUCCESS,
            'error_note' => 'Success',
        ];
    }

    private function complete(Payment $payment, string $clickTransId, string $merchantTransId, array $request): array
    {
        $clickError = (int) ($request['error'] ?? 0);

        if ($clickError < 0) {
            $this->paymentService->markFailed($payment, $request);

            return $this->errorResponse($clickTransId, $merchantTransId, self::ERROR_TRANSACTION_CANCELLED, 'Transaction cancelled');
        }

        $this->paymentService->markPaid($payment, $clickTransId, $request);

        return [
            'click_trans_id' => $clickTransId,
            'merchant_trans_id' => $merchantTransId,
            'merchant_confirm_id' => $payment->id,
            'error' => self::ERROR_SUCCESS,
            'error_note' => 'Success',
        ];
    }

    private function errorResponse(string $clickTransId, string $merchantTransId, int $error, string $note): array
    {
        return [
            'click_trans_id' => $clickTransId,
            'merchant_trans_id' => $merchantTransId,
            'error' => $error,
            'error_note' => $note,
        ];
    }

    private function isSignatureValid(array $request): bool
    {
        $secretKey = (string) Yii::$app->params['payment.click.secretKey'];
        $action = (int) ($request['action'] ?? -1);

        $parts = [
            (string) ($request['click_trans_id'] ?? ''),
            (string) ($request['service_id'] ?? ''),
            $secretKey,
            (string) ($request['merchant_trans_id'] ?? ''),
        ];

        if ($action === self::ACTION_COMPLETE) {
            $parts[] = (string) ($request['merchant_prepare_id'] ?? '');
        }

        $parts[] = (string) ($request['amount'] ?? '');
        $parts[] = (string) $action;
        $parts[] = (string) ($request['sign_time'] ?? '');

        $expected = md5(implode('', $parts));

        return hash_equals($expected, (string) ($request['sign_string'] ?? ''));
    }
}
