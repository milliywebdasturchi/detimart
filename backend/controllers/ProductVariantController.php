<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\ProductVariant;
use common\repositories\AttributeRepository;
use common\repositories\PriceHistoryRepository;
use common\repositories\ProductRepository;
use common\repositories\ProductVariantRepository;
use common\services\Catalog\ProductVariantService;
use Yii;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\Response;

final class ProductVariantController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly ProductVariantRepository $productVariantRepository,
        private readonly ProductRepository $productRepository,
        private readonly AttributeRepository $attributeRepository,
        private readonly ProductVariantService $productVariantService,
        private readonly PriceHistoryRepository $priceHistoryRepository,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    protected function requiredPermission(): string
    {
        return 'manageCatalog';
    }

    public function behaviors(): array
    {
        return [
            ...parent::behaviors(),
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    public function actionCreate(int $productId): string|Response
    {
        $product = $this->productRepository->findById($productId);

        if ($product === null) {
            throw new NotFoundHttpException('Mahsulot topilmadi.');
        }

        $model = new ProductVariant();
        $model->product_id = $product->id;

        if ($model->load(Yii::$app->request->post()) && $this->saveWithRequestData($model)) {
            Yii::$app->session->setFlash('success', 'Variant qo\'shildi.');

            return $this->redirect(['product/update', 'id' => $product->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'product' => $product,
            'attributes' => $this->attributeRepository->findAllWithValues(),
            'selectedValueIds' => [],
        ]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id);
        $product = $model->product;

        if ($model->load(Yii::$app->request->post()) && $this->saveWithRequestData($model)) {
            Yii::$app->session->setFlash('success', 'Variant saqlandi.');

            return $this->redirect(['product/update', 'id' => $product->id]);
        }

        $selectedValueIds = array_map(static fn ($value): int => (int) $value->id, $model->attributeValues);

        return $this->render('update', [
            'model' => $model,
            'product' => $product,
            'attributes' => $this->attributeRepository->findAllWithValues(),
            'selectedValueIds' => $selectedValueIds,
            'priceHistory' => $this->priceHistoryRepository->findByVariant((int) $model->id),
        ]);
    }

    public function actionDelete(int $id): Response
    {
        $model = $this->findModel($id);
        $productId = $model->product_id;

        $this->productVariantService->delete($model);
        Yii::$app->session->setFlash('success', 'Variant o\'chirildi.');

        return $this->redirect(['product/update', 'id' => $productId]);
    }

    private function saveWithRequestData(ProductVariant $model): bool
    {
        $post = Yii::$app->request->post();
        $valueIds = array_map('intval', (array) ($post['attributeValueIds'] ?? []));

        $variantPost = (array) ($post['ProductVariant'] ?? []);
        $model->sale_starts_at = $this->parseDateTimeLocal($variantPost['sale_starts_at'] ?? null);
        $model->sale_ends_at = $this->parseDateTimeLocal($variantPost['sale_ends_at'] ?? null);

        return $this->productVariantService->save($model, $valueIds, (int) Yii::$app->user->id);
    }

    private function parseDateTimeLocal(?string $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        $timestamp = strtotime($value);

        return $timestamp !== false ? $timestamp : null;
    }

    private function findModel(int $id): ProductVariant
    {
        $model = $this->productVariantRepository->findById($id);

        if ($model === null) {
            throw new NotFoundHttpException('Variant topilmadi.');
        }

        return $model;
    }
}
