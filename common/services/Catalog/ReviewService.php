<?php

declare(strict_types=1);

namespace common\services\Catalog;

use common\exceptions\DomainException;
use common\models\Review;
use common\repositories\OrderItemRepository;
use common\repositories\ReviewRepository;
use common\services\Service;
use Yii;

final class ReviewService extends Service
{
    public function __construct(
        private readonly ReviewRepository $reviewRepository,
        private readonly OrderItemRepository $orderItemRepository,
        $config = [],
    ) {
        parent::__construct($config);
    }

    public function create(int $userId, int $productId, int $rating, string $comment): Review
    {
        if ($this->reviewRepository->findByUserAndProduct($userId, $productId) !== null) {
            throw new DomainException(Yii::t('app', 'Siz bu mahsulotga sharh qoldirgansiz.'));
        }

        $review = new Review();
        $review->product_id = $productId;
        $review->user_id = $userId;
        $review->order_id = $this->orderItemRepository->findPurchaseOrderId($userId, $productId);
        $review->rating = $rating;
        $review->comment = $comment;
        $review->status = Review::STATUS_PENDING;

        if (!$review->save()) {
            throw new DomainException(implode(' ', $review->getFirstErrors()));
        }

        return $review;
    }

    public function moderate(Review $review, int $status): void
    {
        $review->status = $status;
        $review->save(false, ['status', 'updated_at']);
    }

    public function delete(Review $review): void
    {
        $this->reviewRepository->delete($review);
    }
}
