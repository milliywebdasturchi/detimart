<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\repositories\NotificationRepository;
use common\services\Customer\NotificationService;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

final class NotificationController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly NotificationService $notificationService,
        private readonly NotificationRepository $notificationRepository,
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
                    'mark-read' => ['post'],
                    'mark-all-read' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        return $this->render('index', [
            'notifications' => $this->notificationRepository->findByUser((int) Yii::$app->user->id, 50),
        ]);
    }

    public function actionMarkRead(int $id): Response
    {
        $notification = $this->notificationRepository->findOwnById($id, (int) Yii::$app->user->id);

        if ($notification === null) {
            throw new NotFoundHttpException('Bildirishnoma topilmadi.');
        }

        $this->notificationService->markRead($notification);

        return $this->redirect(Yii::$app->request->referrer ?: ['index']);
    }

    public function actionMarkAllRead(): Response
    {
        $this->notificationService->markAllRead((int) Yii::$app->user->id);

        return $this->redirect(Yii::$app->request->referrer ?: ['index']);
    }
}
