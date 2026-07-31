<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\models\Product;
use common\repositories\ProductRepository;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

final class ProductController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly ProductRepository $productRepository,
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

        return $this->render('view', [
            'product' => $product,
        ]);
    }
}
