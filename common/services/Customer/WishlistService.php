<?php

declare(strict_types=1);

namespace common\services\Customer;

use common\models\WishlistItem;
use common\repositories\WishlistRepository;
use common\services\Service;

final class WishlistService extends Service
{
    public function __construct(
        private readonly WishlistRepository $wishlistRepository,
        $config = [],
    ) {
        parent::__construct($config);
    }

    /**
     * @return bool true if the product is now on the wishlist, false if it was just removed.
     */
    public function toggle(int $userId, int $productId): bool
    {
        $existing = $this->wishlistRepository->findOne($userId, $productId);

        if ($existing !== null) {
            $existing->delete();

            return false;
        }

        $item = new WishlistItem();
        $item->user_id = $userId;
        $item->product_id = $productId;
        $item->created_at = time();
        $item->save(false);

        return true;
    }
}
