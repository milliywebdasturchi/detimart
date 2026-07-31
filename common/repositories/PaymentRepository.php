<?php

declare(strict_types=1);

namespace common\repositories;

use common\models\Payment;

/**
 * @method Payment|null findById(int $id)
 */
final class PaymentRepository extends Repository
{
    protected function modelClass(): string
    {
        return Payment::class;
    }

    /**
     * @return Payment[]
     */
    public function findByOrder(int $orderId): array
    {
        return Payment::find()
            ->where(['order_id' => $orderId])
            ->orderBy(['id' => SORT_DESC])
            ->all();
    }

    public function findLatestPendingByOrder(int $orderId): ?Payment
    {
        return Payment::find()
            ->where(['order_id' => $orderId, 'status' => Payment::STATUS_PENDING])
            ->orderBy(['id' => SORT_DESC])
            ->one();
    }

    public function findByProviderTransactionId(string $provider, string $transactionId): ?Payment
    {
        return Payment::find()
            ->where(['provider' => $provider, 'provider_transaction_id' => $transactionId])
            ->one();
    }
}
