<?php

declare(strict_types=1);

namespace backend\controllers;

use common\exceptions\DomainException;
use common\models\Category;
use common\repositories\CategoryRepository;
use common\services\Catalog\CategoryService;
use Yii;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\Response;

final class CategoryController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly CategoryRepository $categoryRepository,
        private readonly CategoryService $categoryService,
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
            'categories' => $this->categoryRepository->findTree(),
        ]);
    }

    public function actionCreate(): string|Response
    {
        $model = new Category();

        if ($model->load(Yii::$app->request->post()) && $this->categoryService->save($model)) {
            Yii::$app->session->setFlash('success', 'Kategoriya yaratildi.');

            return $this->redirect(['index']);
        }

        return $this->render('create', [
            'model' => $model,
            'categories' => $this->categoryRepository->findTree(),
        ]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $this->categoryService->save($model)) {
            Yii::$app->session->setFlash('success', 'Kategoriya saqlandi.');

            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
            'categories' => $this->categoryRepository->findTree(),
        ]);
    }

    public function actionDelete(int $id): Response
    {
        $model = $this->findModel($id);

        try {
            $this->categoryService->delete($model);
            Yii::$app->session->setFlash('success', 'Kategoriya o\'chirildi.');
        } catch (DomainException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['index']);
    }

    private function findModel(int $id): Category
    {
        $model = $this->categoryRepository->findById($id);

        if ($model === null) {
            throw new NotFoundHttpException('Kategoriya topilmadi.');
        }

        return $model;
    }
}
