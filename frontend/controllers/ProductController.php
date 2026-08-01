<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\models\Product;
use common\repositories\ProductRepository;
use common\repositories\ReviewRepository;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

final class ProductController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly ProductRepository $productRepository,
        private readonly ReviewRepository $reviewRepository,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    public function actionView(string $slug): string
    {
        $product = $this->productRepository->findBySlug($slug);

        if ($product === null || $product->status !== Product::STATUS_ACTIVE) {
            throw new NotFoundHttpException('Mahsulot topilmadi.');
        }

        $ownReview = !Yii::$app->user->isGuest
            ? $this->reviewRepository->findByUserAndProduct((int) Yii::$app->user->id, (int) $product->id)
            : null;

        return $this->render('view', [
            'product' => $product,
            'reviews' => $this->reviewRepository->findApprovedByProduct((int) $product->id),
            'averageRating' => $this->reviewRepository->averageRatingByProduct((int) $product->id),
            'reviewCount' => $this->reviewRepository->countApprovedByProduct((int) $product->id),
            'ownReview' => $ownReview,
        ]);
    }
}
