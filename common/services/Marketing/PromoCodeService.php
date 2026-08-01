<?php

declare(strict_types=1);

namespace common\services\Marketing;

use common\exceptions\DomainException;
use common\models\PromoCode;
use common\models\PromoCodeUsage;
use common\repositories\PromoCodeRepository;
use common\services\Service;

final class PromoCodeService extends Service
{
    public function __construct(
        private readonly PromoCodeRepository $promoCodeRepository,
        $config = [],
    ) {
        parent::__construct($config);
    }

    public function validateForOrder(string $code, float $orderTotal): PromoCode
    {
        $promo = $this->promoCodeRepository->findByCode($code);

        if ($promo === null) {
            throw new DomainException('Promo kod topilmadi.');
        }

        if (!$promo->isCurrentlyValid()) {
            throw new DomainException('Promo kod muddati tugagan yoki faol emas.');
        }

        if ($orderTotal < (float) $promo->min_order_amount) {
            throw new DomainException(sprintf(
                'Ushbu promo kod uchun buyurtma summasi kamida %s so\'m bo\'lishi kerak.',
                number_format((float) $promo->min_order_amount, 0, '.', ' '),
            ));
        }

        return $promo;
    }

    public function save(PromoCode $promoCode): bool
    {
        return $this->promoCodeRepository->save($promoCode);
    }

    public function delete(PromoCode $promoCode): void
    {
        $this->promoCodeRepository->delete($promoCode);
    }

    public function recordUsage(PromoCode $promoCode, int $orderId, int $userId, float $discountAmount): void
    {
        $promoCode->updateCounters(['used_count' => 1]);

        $usage = new PromoCodeUsage();
        $usage->promo_code_id = $promoCode->id;
        $usage->order_id = $orderId;
        $usage->user_id = $userId;
        $usage->discount_amount = (string) $discountAmount;
        $usage->created_at = time();
        $usage->save(false);
    }
}
