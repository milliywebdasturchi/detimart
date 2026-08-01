<?php

declare(strict_types=1);

namespace common\services\Customer;

use common\exceptions\DomainException;
use common\models\CompareItem;
use common\repositories\CompareRepository;
use common\services\Service;
use Yii;

final class CompareService extends Service
{
    private const MAX_ITEMS = 4;

    public function __construct(
        private readonly CompareRepository $compareRepository,
        $config = [],
    ) {
        parent::__construct($config);
    }

    /**
     * @return bool true if the product is now in the comparison list, false if it was just removed.
     */
    public function toggle(int $userId, int $productId): bool
    {
        $existing = $this->compareRepository->findOne($userId, $productId);

        if ($existing !== null) {
            $existing->delete();

            return false;
        }

        if ($this->compareRepository->countByUser($userId) >= self::MAX_ITEMS) {
            throw new DomainException(Yii::t('app', 'Solishtirish uchun bir vaqtning o\'zida ko\'pi bilan {max} ta mahsulot tanlash mumkin.', [
                'max' => self::MAX_ITEMS,
            ]));
        }

        $item = new CompareItem();
        $item->user_id = $userId;
        $item->product_id = $productId;
        $item->created_at = time();
        $item->save(false);

        return true;
    }

    public function clear(int $userId): void
    {
        CompareItem::deleteAll(['user_id' => $userId]);
    }
}
