<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\Order;
use common\repositories\OrderRepository;
use common\services\Shop\OrderStatusService;
use Yii;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\Response;

final class OrderController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly OrderRepository $orderRepository,
        private readonly OrderStatusService $orderStatusService,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    protected function requiredPermission(): string
    {
        return 'manageOrders';
    }

    public function behaviors(): array
    {
        return [
            ...parent::behaviors(),
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'change-status' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $status = Yii::$app->request->get('status');
        $status = $status !== null && $status !== '' ? (int) $status : null;

        return $this->render('index', [
            'orders' => $this->orderRepository->findAllOrdered($status),
            'currentStatus' => $status,
        ]);
    }

    public function actionView(int $id): string
    {
        return $this->render('view', ['order' => $this->findModel($id)]);
    }

    public function actionChangeStatus(int $id): Response
    {
        $order = $this->findModel($id);
        $newStatus = (int) Yii::$app->request->post('status');
        $comment = trim((string) Yii::$app->request->post('comment', ''));

        if (!in_array($newStatus, Order::statusList(), true)) {
            Yii::$app->session->setFlash('error', Yii::t('app', 'Noto\'g\'ri holat tanlandi.'));

            return $this->redirect(['view', 'id' => $id]);
        }

        $this->orderStatusService->changeStatus($order, $newStatus, $comment, (int) Yii::$app->user->id);
        Yii::$app->session->setFlash('success', Yii::t('app', 'Buyurtma holati yangilandi.'));

        return $this->redirect(['view', 'id' => $id]);
    }

    private function findModel(int $id): Order
    {
        $model = $this->orderRepository->findById($id);

        if ($model === null) {
            throw new NotFoundHttpException(Yii::t('app', 'Buyurtma topilmadi.'));
        }

        return $model;
    }
}
