<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\PromoCode;
use common\repositories\PromoCodeRepository;
use common\services\Marketing\PromoCodeService;
use Yii;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\Response;

final class PromoCodeController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly PromoCodeRepository $promoCodeRepository,
        private readonly PromoCodeService $promoCodeService,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    protected function requiredPermission(): string
    {
        return 'managePromoCodes';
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
            'promoCodes' => $this->promoCodeRepository->findAllOrdered(),
        ]);
    }

    public function actionCreate(): string|Response
    {
        $model = new PromoCode();

        if ($model->load(Yii::$app->request->post()) && $this->saveWithDates($model)) {
            Yii::$app->session->setFlash('success', 'Promo kod yaratildi.');

            return $this->redirect(['index']);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $this->saveWithDates($model)) {
            Yii::$app->session->setFlash('success', 'Promo kod saqlandi.');

            return $this->redirect(['index']);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete(int $id): Response
    {
        $this->promoCodeService->delete($this->findModel($id));
        Yii::$app->session->setFlash('success', 'Promo kod o\'chirildi.');

        return $this->redirect(['index']);
    }

    private function saveWithDates(PromoCode $model): bool
    {
        $post = (array) Yii::$app->request->post('PromoCode', []);
        $model->valid_from = $this->parseDateTimeLocal($post['valid_from'] ?? null);
        $model->valid_until = $this->parseDateTimeLocal($post['valid_until'] ?? null);

        return $this->promoCodeService->save($model);
    }

    private function parseDateTimeLocal(?string $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        $timestamp = strtotime($value);

        return $timestamp !== false ? $timestamp : null;
    }

    private function findModel(int $id): PromoCode
    {
        $model = $this->promoCodeRepository->findById($id);

        if ($model === null) {
            throw new NotFoundHttpException('Promo kod topilmadi.');
        }

        return $model;
    }
}
