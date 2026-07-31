<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\models\Order;
use common\repositories\OrderRepository;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

final class OrderController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly OrderRepository $orderRepository,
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
        ];
    }

    public function actionIndex(): string
    {
        return $this->render('index', [
            'orders' => $this->orderRepository->findByUser((int) Yii::$app->user->id),
        ]);
    }

    public function actionView(int $id): string
    {
        $order = $this->findOwnOrder($id);

        return $this->render('view', ['order' => $order]);
    }

    private function findOwnOrder(int $id): Order
    {
        $order = $this->orderRepository->findOwnById($id, (int) Yii::$app->user->id);

        if ($order === null) {
            throw new NotFoundHttpException('Buyurtma topilmadi.');
        }

        return $order;
    }
}
