<?php

declare(strict_types=1);

namespace common\contracts\Payment;

use common\models\Payment;

/**
 * One implementation per online gateway (Click, Payme, Paynet). Cash is not a provider — it
 * never leaves the site, so it is handled directly by CheckoutService/OrderStatusService.
 */
interface PaymentProviderInterface
{
    public function getCode(): string;

    /**
     * URL the customer is redirected to in order to pay.
     */
    public function buildRedirectUrl(Payment $payment): string;

    /**
     * Handles a provider webhook/callback request and returns the array to send back as the
     * JSON response body. Never throws for business-level rejections (wrong amount, unknown
     * transaction, etc.) — those are reported through the provider's own error payload so the
     * gateway gets a well-formed response; only unexpected failures should throw.
     *
     * @param array<string, mixed> $request
     * @return array<string, mixed>
     */
    public function handleCallback(array $request): array;
}
