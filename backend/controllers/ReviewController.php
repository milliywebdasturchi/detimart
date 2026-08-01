<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\Review;
use common\repositories\ReviewRepository;
use common\services\Catalog\ReviewService;
use Yii;
use yii\data\Pagination;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\Response;

final class ReviewController extends Controller
{
    private const PAGE_SIZE = 30;

    public function __construct(
        $id,
        $module,
        private readonly ReviewRepository $reviewRepository,
        private readonly ReviewService $reviewService,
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
                    'approve' => ['post'],
                    'reject' => ['post'],
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $status = Yii::$app->request->get('status', (string) Review::STATUS_PENDING);
        $status = $status === 'all' ? null : (int) $status;

        $pagination = new Pagination([
            'totalCount' => $this->reviewRepository->countAll($status),
            'defaultPageSize' => self::PAGE_SIZE,
        ]);

        return $this->render('index', [
            'reviews' => $this->reviewRepository->findAllOrdered($status, $pagination->limit, $pagination->offset),
            'pagination' => $pagination,
            'currentStatus' => $status,
        ]);
    }

    public function actionApprove(int $id): Response
    {
        $this->reviewService->moderate($this->findModel($id), Review::STATUS_APPROVED);
        Yii::$app->session->setFlash('success', 'Sharh tasdiqlandi.');

        return $this->redirect(['index']);
    }

    public function actionReject(int $id): Response
    {
        $this->reviewService->moderate($this->findModel($id), Review::STATUS_REJECTED);
        Yii::$app->session->setFlash('success', 'Sharh rad etildi.');

        return $this->redirect(['index']);
    }

    public function actionDelete(int $id): Response
    {
        $this->reviewService->delete($this->findModel($id));
        Yii::$app->session->setFlash('success', 'Sharh o\'chirildi.');

        return $this->redirect(['index']);
    }

    private function findModel(int $id): Review
    {
        $model = $this->reviewRepository->findById($id);

        if ($model === null) {
            throw new NotFoundHttpException('Sharh topilmadi.');
        }

        return $model;
    }
}
