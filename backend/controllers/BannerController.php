<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\Banner;
use common\repositories\BannerRepository;
use common\services\Marketing\BannerService;
use Yii;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\Response;

final class BannerController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly BannerRepository $bannerRepository,
        private readonly BannerService $bannerService,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    protected function requiredPermission(): string
    {
        return 'manageBanners';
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
            'banners' => $this->bannerRepository->findAllOrdered(),
        ]);
    }

    public function actionCreate(): string|Response
    {
        $model = new Banner();

        if ($model->load(Yii::$app->request->post()) && $this->saveWithDates($model)) {
            Yii::$app->session->setFlash('success', 'Banner yaratildi.');

            return $this->redirect(['index']);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $this->saveWithDates($model)) {
            Yii::$app->session->setFlash('success', 'Banner saqlandi.');

            return $this->redirect(['index']);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete(int $id): Response
    {
        $this->bannerService->delete($this->findModel($id));
        Yii::$app->session->setFlash('success', 'Banner o\'chirildi.');

        return $this->redirect(['index']);
    }

    private function saveWithDates(Banner $model): bool
    {
        $post = (array) Yii::$app->request->post('Banner', []);
        $model->starts_at = $this->parseDateTimeLocal($post['starts_at'] ?? null);
        $model->ends_at = $this->parseDateTimeLocal($post['ends_at'] ?? null);

        return $this->bannerService->save($model);
    }

    private function parseDateTimeLocal(?string $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        $timestamp = strtotime($value);

        return $timestamp !== false ? $timestamp : null;
    }

    private function findModel(int $id): Banner
    {
        $model = $this->bannerRepository->findById($id);

        if ($model === null) {
            throw new NotFoundHttpException('Banner topilmadi.');
        }

        return $model;
    }
}
