<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\Product;
use common\repositories\BrandRepository;
use common\repositories\CategoryRepository;
use common\repositories\ProductRepository;
use common\services\Catalog\ProductService;
use Yii;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\Response;

final class ProductController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly ProductRepository $productRepository,
        private readonly CategoryRepository $categoryRepository,
        private readonly BrandRepository $brandRepository,
        private readonly ProductService $productService,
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

    public function actionIndex(): string
    {
        return $this->render('index', [
            'products' => $this->productRepository->findAllOrdered(),
        ]);
    }

    public function actionCreate(): string|Response
    {
        $model = new Product();

        if ($model->load(Yii::$app->request->post()) && $this->saveWithRequestData($model)) {
            Yii::$app->session->setFlash('success', 'Mahsulot yaratildi.');

            return $this->redirect(['update', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'categories' => $this->categoryRepository->findTree(),
            'brands' => $this->brandRepository->findAllOrdered(),
            'selectedCategoryIds' => [],
            'imagePaths' => [],
        ]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $this->saveWithRequestData($model)) {
            Yii::$app->session->setFlash('success', 'Mahsulot saqlandi.');

            return $this->redirect(['update', 'id' => $model->id]);
        }

        $selectedCategoryIds = array_map(static fn ($category): int => (int) $category->id, $model->categories);
        $imagePaths = array_map(static fn ($image): string => $image->path, $model->images);

        return $this->render('update', [
            'model' => $model,
            'categories' => $this->categoryRepository->findTree(),
            'brands' => $this->brandRepository->findAllOrdered(),
            'selectedCategoryIds' => $selectedCategoryIds,
            'imagePaths' => $imagePaths,
            'variants' => $model->variants,
        ]);
    }

    public function actionDelete(int $id): Response
    {
        $this->productService->delete($this->findModel($id));
        Yii::$app->session->setFlash('success', 'Mahsulot o\'chirildi.');

        return $this->redirect(['index']);
    }

    private function saveWithRequestData(Product $model): bool
    {
        $post = Yii::$app->request->post();
        $categoryIds = array_map('intval', (array) ($post['categoryIds'] ?? []));
        $imagePaths = preg_split('/\R/u', (string) ($post['imagePaths'] ?? ''), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return $this->productService->save($model, $categoryIds, $imagePaths);
    }

    private function findModel(int $id): Product
    {
        $model = $this->productRepository->findWithDetails($id);

        if ($model === null) {
            throw new NotFoundHttpException('Mahsulot topilmadi.');
        }

        return $model;
    }
}
