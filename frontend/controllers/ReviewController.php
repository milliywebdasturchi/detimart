<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\exceptions\DomainException;
use common\models\Product;
use common\repositories\ProductRepository;
use common\services\Catalog\ReviewService;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

final class ReviewController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly ReviewService $reviewService,
        private readonly ProductRepository $productRepository,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['@']],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'create' => ['post'],
                ],
            ],
        ];
    }

    public function actionCreate(): Response
    {
        $productId = (int) Yii::$app->request->post('productId');
        $product = $this->productRepository->findById($productId);

        if ($product === null || $product->status !== Product::STATUS_ACTIVE) {
            throw new NotFoundHttpException('Mahsulot topilmadi.');
        }

        $rating = (int) Yii::$app->request->post('rating');
        $comment = trim((string) Yii::$app->request->post('comment', ''));

        try {
            $this->reviewService->create((int) Yii::$app->user->id, $productId, $rating, $comment);
            Yii::$app->session->setFlash('success', 'Sharhingiz uchun rahmat! U moderatsiyadan so\'ng ko\'rinadi.');
        } catch (DomainException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['/product/view', 'slug' => $product->slug]);
    }
}
