<?php

declare(strict_types=1);

namespace common\services\Payment\Providers;

use common\contracts\Payment\PaymentProviderInterface;
use common\models\Order;
use common\models\Payment;
use common\models\PaymentLog;
use common\services\Payment\PaymentService;
use common\services\Shop\OrderStatusService;
use Yii;

/**
 * Payme Merchant API (JSON-RPC 2.0, https://developer.help.paycom.uz). One endpoint dispatches
 * on `method`; amounts travel in tiyin (so'm * 100). Authentication is HTTP Basic
 * ("Paycom:<secret key>"), checked by the caller and passed in as $request['_auth'].
 *
 * NOTE: merchant credentials in params.php are empty placeholders — verify this against
 * Payme's merchant cabinet sandbox before going live.
 */
final class PaymePaymentProvider implements PaymentProviderInterface
{
    private const ERROR_PARSE = -32700;
    private const ERROR_AUTH = -32504;
    private const ERROR_ORDER_NOT_FOUND = -31050;
    private const ERROR_INVALID_AMOUNT = -31001;
    private const ERROR_TRANSACTION_NOT_FOUND = -31003;
    private const ERROR_UNABLE_TO_PERFORM = -31008;

    public function __construct(
        private readonly PaymentService $paymentService,
        private readonly OrderStatusService $orderStatusService,
    ) {
    }

    public function getCode(): string
    {
        return Payment::PROVIDER_PAYME;
    }

    public function buildRedirectUrl(Payment $payment): string
    {
        $merchantId = (string) Yii::$app->params['payment.payme.merchantId'];
        $amountTiyin = (int) round(((float) $payment->amount) * 100);

        $params = "m={$merchantId};ac.order_id={$payment->order_id};a={$amountTiyin}";

        return 'https://checkout.paycom.uz/' . base64_encode($params);
    }

    public function handleCallback(array $request): array
    {
        $this->paymentService->log(null, $this->getCode(), PaymentLog::DIRECTION_IN, (string) ($request['method'] ?? null), $request);

        if (!$this->isAuthorized($request)) {
            return $this->errorResponse($request, self::ERROR_AUTH, 'Insufficient privilege');
        }

        $method = (string) ($request['method'] ?? '');
        $params = (array) ($request['params'] ?? []);

        return match ($method) {
            'CheckPerformTransaction' => $this->checkPerformTransaction($request, $params),
            'CreateTransaction' => $this->createTransaction($request, $params),
            'PerformTransaction' => $this->performTransaction($request, $params),
            'CancelTransaction' => $this->cancelTransaction($request, $params),
            'CheckTransaction' => $this->checkTransaction($request, $params),
            default => $this->errorResponse($request, self::ERROR_PARSE, 'Unknown method'),
        };
    }

    private function checkPerformTransaction(array $request, array $params): array
    {
        [$payment, $error] = $this->resolveByOrderId($request, $params);

        if ($error !== null) {
            return $error;
        }

        $amount = (int) ($params['amount'] ?? 0);

        if ($amount !== (int) round(((float) $payment->amount) * 100)) {
            return $this->errorResponse($request, self::ERROR_INVALID_AMOUNT, 'Invalid amount');
        }

        return $this->result($request, ['allow' => true]);
    }

    private function createTransaction(array $request, array $params): array
    {
        $providerTransactionId = (string) ($params['id'] ?? '');
        $existing = $this->paymentService->findByProviderTransactionId($this->getCode(), $providerTransactionId);

        if ($existing !== null) {
            return $this->result($request, [
                'create_time' => $existing->created_at * 1000,
                'transaction' => (string) $existing->id,
                'state' => $existing->status === Payment::STATUS_PAID ? 2 : 1,
            ]);
        }

        [$payment, $error] = $this->resolveByOrderId($request, $params);

        if ($error !== null) {
            return $error;
        }

        if ($payment->status !== Payment::STATUS_PENDING) {
            return $this->errorResponse($request, self::ERROR_UNABLE_TO_PERFORM, 'Order already has a transaction');
        }

        $amount = (int) ($params['amount'] ?? 0);

        if ($amount !== (int) round(((float) $payment->amount) * 100)) {
            return $this->errorResponse($request, self::ERROR_INVALID_AMOUNT, 'Invalid amount');
        }

        $this->paymentService->attachProviderTransactionId($payment, $providerTransactionId);

        return $this->result($request, [
            'create_time' => $payment->created_at * 1000,
            'transaction' => (string) $payment->id,
            'state' => 1,
        ]);
    }

    private function performTransaction(array $request, array $params): array
    {
        $payment = $this->paymentService->findByProviderTransactionId($this->getCode(), (string) ($params['id'] ?? ''));

        if ($payment === null) {
            return $this->errorResponse($request, self::ERROR_TRANSACTION_NOT_FOUND, 'Transaction not found');
        }

        if ($payment->status === Payment::STATUS_PAID) {
            return $this->result($request, [
                'transaction' => (string) $payment->id,
                'perform_time' => $payment->paid_at * 1000,
                'state' => 2,
            ]);
        }

        if ($payment->status !== Payment::STATUS_PENDING) {
            return $this->errorResponse($request, self::ERROR_UNABLE_TO_PERFORM, 'Unable to perform operation');
        }

        $this->paymentService->markPaid($payment, (string) ($params['id'] ?? ''), $request);

        return $this->result($request, [
            'transaction' => (string) $payment->id,
            'perform_time' => (int) $payment->paid_at * 1000,
            'state' => 2,
        ]);
    }

    private function cancelTransaction(array $request, array $params): array
    {
        $payment = $this->paymentService->findByProviderTransactionId($this->getCode(), (string) ($params['id'] ?? ''));

        if ($payment === null) {
            return $this->errorResponse($request, self::ERROR_TRANSACTION_NOT_FOUND, 'Transaction not found');
        }

        $wasPaid = $payment->status === Payment::STATUS_PAID;

        if ($wasPaid) {
            $order = $payment->order;

            if ($order->status !== Order::STATUS_CANCELLED) {
                $this->orderStatusService->changeStatus($order, Order::STATUS_CANCELLED, 'Payme orqali bekor qilindi.', null);
            }
        }

        $payment->status = Payment::STATUS_CANCELLED;
        $payment->save(false, ['status', 'updated_at']);
        $this->paymentService->log($payment, $this->getCode(), PaymentLog::DIRECTION_IN, 'CancelTransaction', $request);

        return $this->result($request, [
            'transaction' => (string) $payment->id,
            'cancel_time' => time() * 1000,
            'state' => $wasPaid ? -2 : -1,
        ]);
    }

    private function checkTransaction(array $request, array $params): array
    {
        $payment = $this->paymentService->findByProviderTransactionId($this->getCode(), (string) ($params['id'] ?? ''));

        if ($payment === null) {
            return $this->errorResponse($request, self::ERROR_TRANSACTION_NOT_FOUND, 'Transaction not found');
        }

        $state = match ($payment->status) {
            Payment::STATUS_PAID => 2,
            Payment::STATUS_FAILED, Payment::STATUS_CANCELLED => -1,
            default => 1,
        };

        return $this->result($request, [
            'create_time' => $payment->created_at * 1000,
            'perform_time' => $payment->paid_at !== null ? $payment->paid_at * 1000 : 0,
            'cancel_time' => $state < 0 ? $payment->updated_at * 1000 : 0,
            'transaction' => (string) $payment->id,
            'state' => $state,
        ]);
    }

    /**
     * @return array{0: Payment|null, 1: array|null}
     */
    private function resolveByOrderId(array $request, array $params): array
    {
        $orderId = (int) ($params['account']['order_id'] ?? 0);
        $payment = $this->paymentService->findLatestPendingByOrder($orderId);

        if ($payment === null) {
            return [null, $this->errorResponse($request, self::ERROR_ORDER_NOT_FOUND, 'Order not found')];
        }

        return [$payment, null];
    }

    private function isAuthorized(array $request): bool
    {
        $auth = (string) ($request['_auth'] ?? '');

        if (!str_starts_with($auth, 'Basic ')) {
            return false;
        }

        $decoded = base64_decode(substr($auth, 6), true);
        $secretKey = (string) Yii::$app->params['payment.payme.secretKey'];

        return $decoded === 'Paycom:' . $secretKey;
    }

    private function result(array $request, array $result): array
    {
        return ['jsonrpc' => '2.0', 'id' => $request['id'] ?? null, 'result' => $result];
    }

    private function errorResponse(array $request, int $code, string $message): array
    {
        return [
            'jsonrpc' => '2.0',
            'id' => $request['id'] ?? null,
            'error' => ['code' => $code, 'message' => ['uz' => $message, 'ru' => $message, 'en' => $message]],
        ];
    }
}
