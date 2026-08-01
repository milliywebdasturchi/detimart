<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\Brand;
use common\repositories\BrandRepository;
use common\services\Catalog\BrandService;
use Yii;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\Response;

final class BrandController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly BrandRepository $brandRepository,
        private readonly BrandService $brandService,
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
            'brands' => $this->brandRepository->findAllOrdered(),
        ]);
    }

    public function actionCreate(): string|Response
    {
        $model = new Brand();

        if ($model->load(Yii::$app->request->post()) && $this->brandService->save($model)) {
            Yii::$app->session->setFlash('success', 'Brend yaratildi.');

            return $this->redirect(['index']);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $this->brandService->save($model)) {
            Yii::$app->session->setFlash('success', 'Brend saqlandi.');

            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete(int $id): Response
    {
        $this->brandService->delete($this->findModel($id));
        Yii::$app->session->setFlash('success', 'Brend o\'chirildi.');

        return $this->redirect(['index']);
    }

    private function findModel(int $id): Brand
    {
        $model = $this->brandRepository->findById($id);

        if ($model === null) {
            throw new NotFoundHttpException('Brend topilmadi.');
        }

        return $model;
    }
}
