<?php

declare(strict_types=1);

namespace common\services\Payment\Providers;

use common\contracts\Payment\PaymentProviderInterface;
use common\models\Payment;
use common\models\PaymentLog;
use common\services\Payment\PaymentService;
use Yii;

/**
 * Paynet billing API. Structured like the commonly published Paynet merchant integration guide
 * (GetInformation / PerformTransaction / CheckTransaction / CancelTransaction over one JSON
 * endpoint, order lookup via params.fields.order_id).
 *
 * NOTE: unlike Click and Payme, Paynet does not have one universally fixed public protocol —
 * exact method names, field casing and error codes vary by merchant category and must be
 * confirmed against the merchant cabinet's own PDF/API doc once a real Paynet account exists.
 * Treat this provider as a structural starting point, not a certified integration.
 */
final class PaynetPaymentProvider implements PaymentProviderInterface
{
    private const ERROR_ORDER_NOT_FOUND = -1;
    private const ERROR_INVALID_AMOUNT = -2;
    private const ERROR_TRANSACTION_NOT_FOUND = -3;
    private const ERROR_UNABLE_TO_PERFORM = -4;
    private const ERROR_UNKNOWN_METHOD = -9;

    public function __construct(
        private readonly PaymentService $paymentService,
    ) {
    }

    public function getCode(): string
    {
        return Payment::PROVIDER_PAYNET;
    }

    public function buildRedirectUrl(Payment $payment): string
    {
        $merchantId = (string) Yii::$app->params['payment.paynet.merchantId'];

        return 'https://my.paynet.uz/pay?' . http_build_query([
            'merchant' => $merchantId,
            'amount' => $payment->amount,
            'order_id' => $payment->order_id,
        ]);
    }

    public function handleCallback(array $request): array
    {
        $method = (string) ($request['method'] ?? '');
        $params = (array) ($request['params'] ?? []);

        $this->paymentService->log(null, $this->getCode(), PaymentLog::DIRECTION_IN, $method, $request);

        return match ($method) {
            'GetInformation' => $this->getInformation($request, $params),
            'PerformTransaction' => $this->performTransaction($request, $params),
            'CheckTransaction' => $this->checkTransaction($request, $params),
            'CancelTransaction' => $this->cancelTransaction($request, $params),
            default => $this->errorResponse($request, self::ERROR_UNKNOWN_METHOD, 'Unknown method'),
        };
    }

    private function getInformation(array $request, array $params): array
    {
        $orderId = (int) ($params['fields']['order_id'] ?? 0);
        $payment = $this->paymentService->findLatestPendingByOrder($orderId);

        if ($payment === null) {
            return $this->errorResponse($request, self::ERROR_ORDER_NOT_FOUND, 'Order not found');
        }

        return $this->result($request, [
            'order_id' => $payment->order_id,
            'amount' => (float) $payment->amount,
        ]);
    }

    private function performTransaction(array $request, array $params): array
    {
        $orderId = (int) ($params['fields']['order_id'] ?? 0);
        $transId = (string) ($params['trans_id'] ?? '');
        $amount = (float) ($params['amount'] ?? 0);

        $payment = $this->paymentService->findByProviderTransactionId($this->getCode(), $transId)
            ?? $this->paymentService->findLatestPendingByOrder($orderId);

        if ($payment === null) {
            return $this->errorResponse($request, self::ERROR_ORDER_NOT_FOUND, 'Order not found');
        }

        if ((float) $payment->amount !== $amount) {
            return $this->errorResponse($request, self::ERROR_INVALID_AMOUNT, 'Invalid amount');
        }

        if ($payment->status !== Payment::STATUS_PAID && $payment->status !== Payment::STATUS_PENDING) {
            return $this->errorResponse($request, self::ERROR_UNABLE_TO_PERFORM, 'Unable to perform operation');
        }

        $this->paymentService->markPaid($payment, $transId, $request);

        return $this->result($request, [
            'trans_id' => $transId,
            'order_id' => $payment->order_id,
            'status' => 'confirmed',
        ]);
    }

    private function checkTransaction(array $request, array $params): array
    {
        $payment = $this->paymentService->findByProviderTransactionId($this->getCode(), (string) ($params['trans_id'] ?? ''));

        if ($payment === null) {
            return $this->errorResponse($request, self::ERROR_TRANSACTION_NOT_FOUND, 'Transaction not found');
        }

        return $this->result($request, [
            'trans_id' => $payment->provider_transaction_id,
            'order_id' => $payment->order_id,
            'status' => $payment->status === Payment::STATUS_PAID ? 'confirmed' : 'pending',
        ]);
    }

    private function cancelTransaction(array $request, array $params): array
    {
        $payment = $this->paymentService->findByProviderTransactionId($this->getCode(), (string) ($params['trans_id'] ?? ''));

        if ($payment === null) {
            return $this->errorResponse($request, self::ERROR_TRANSACTION_NOT_FOUND, 'Transaction not found');
        }

        $this->paymentService->markFailed($payment, $request);

        return $this->result($request, [
            'trans_id' => $payment->provider_transaction_id,
            'order_id' => $payment->order_id,
            'status' => 'cancelled',
        ]);
    }

    private function result(array $request, array $result): array
    {
        return ['jsonrpc' => '2.0', 'id' => $request['id'] ?? null, 'result' => $result];
    }

    private function errorResponse(array $request, int $code, string $message): array
    {
        return ['jsonrpc' => '2.0', 'id' => $request['id'] ?? null, 'error' => ['code' => $code, 'message' => $message]];
    }
}
