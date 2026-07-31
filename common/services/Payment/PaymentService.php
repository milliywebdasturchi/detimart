<?php

declare(strict_types=1);

namespace common\services\Payment;

use common\contracts\Payment\PaymentProviderInterface;
use common\dto\Payment\PaymentInitResult;
use common\events\PaymentSuccessEvent;
use common\exceptions\PaymentException;
use common\models\Order;
use common\models\Payment;
use common\models\PaymentLog;
use common\repositories\PaymentRepository;
use common\services\Service;
use common\services\Shop\OrderStatusService;
use Yii;

/**
 * Orchestrates payment attempts: creates/reuses a Payment row for an Order, hands the
 * customer off to a provider, and applies the outcome once the provider confirms or rejects
 * it. Provider classes own the wire protocol; this service owns persistence and the Order
 * status transition, so every provider behaves consistently.
 */
final class PaymentService extends Service
{
    public function __construct(
        private readonly PaymentRepository $paymentRepository,
        private readonly OrderStatusService $orderStatusService,
        $config = [],
    ) {
        parent::__construct($config);
    }

    public function initiate(Order $order, PaymentProviderInterface $provider): PaymentInitResult
    {
        $payment = $this->paymentRepository->findLatestPendingByOrder((int) $order->id);

        if ($payment === null) {
            $payment = new Payment();
            $payment->order_id = $order->id;
            $payment->provider = $provider->getCode();
            $payment->status = Payment::STATUS_PENDING;
            $payment->amount = $order->total;

            if (!$payment->save()) {
                throw new PaymentException(implode(' ', $payment->getFirstErrors()));
            }
        }

        $redirectUrl = $provider->buildRedirectUrl($payment);

        $this->log($payment, $provider->getCode(), PaymentLog::DIRECTION_OUT, 'initiate', [
            'order_id' => $order->id,
            'redirect_url' => $redirectUrl,
        ]);

        return new PaymentInitResult($payment, $redirectUrl);
    }

    public function findLatestPendingByOrder(int $orderId): ?Payment
    {
        return $this->paymentRepository->findLatestPendingByOrder($orderId);
    }

    public function findByProviderTransactionId(string $provider, string $transactionId): ?Payment
    {
        return $this->paymentRepository->findByProviderTransactionId($provider, $transactionId);
    }

    public function attachProviderTransactionId(Payment $payment, string $transactionId): void
    {
        $payment->provider_transaction_id = $transactionId;
        $payment->save(false, ['provider_transaction_id', 'updated_at']);
    }

    /**
     * Idempotent: a provider may retry the same success callback, so a payment that is
     * already paid is left untouched instead of re-applying the order transition.
     *
     * @param array<string, mixed> $rawPayload
     */
    public function markPaid(Payment $payment, ?string $providerTransactionId, array $rawPayload): void
    {
        if ($payment->status === Payment::STATUS_PAID) {
            return;
        }

        $order = $payment->order;
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $payment->status = Payment::STATUS_PAID;
            $payment->paid_at = time();

            if ($providerTransactionId !== null) {
                $payment->provider_transaction_id = $providerTransactionId;
            }

            if (!$payment->save(false, ['status', 'paid_at', 'provider_transaction_id', 'updated_at'])) {
                throw new PaymentException('To\'lovni saqlab bo\'lmadi.');
            }

            if ($order->status !== Order::STATUS_CONFIRMED) {
                $this->orderStatusService->changeStatus(
                    $order,
                    Order::STATUS_CONFIRMED,
                    'To\'lov ' . $payment->provider . ' orqali tasdiqlandi.',
                    null,
                );
            }

            $transaction->commit();
        } catch (\Throwable $e) {
            $transaction->rollBack();

            throw $e;
        }

        $this->log($payment, $payment->provider, PaymentLog::DIRECTION_IN, 'markPaid', $rawPayload);

        $order->trigger(Payment::EVENT_PAYMENT_SUCCESS, new PaymentSuccessEvent([
            'order' => $order,
            'payment' => $payment,
        ]));
    }

    /**
     * @param array<string, mixed> $rawPayload
     */
    public function markFailed(Payment $payment, array $rawPayload): void
    {
        if ($payment->status === Payment::STATUS_PAID) {
            return;
        }

        $payment->status = Payment::STATUS_FAILED;
        $payment->save(false, ['status', 'updated_at']);

        $this->log($payment, $payment->provider, PaymentLog::DIRECTION_IN, 'markFailed', $rawPayload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function log(?Payment $payment, string $provider, string $direction, ?string $method, array $payload): void
    {
        $log = new PaymentLog();
        $log->payment_id = $payment?->id;
        $log->provider = $provider;
        $log->direction = $direction;
        $log->method = $method;
        $log->payload = (string) json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $log->created_at = time();
        $log->save(false);
    }
}
