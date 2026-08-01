<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\Notification;
use common\repositories\UserRepository;
use common\services\Customer\NotificationService;
use Yii;
use yii\filters\VerbFilter;
use yii\web\Response;

final class NotificationBroadcastController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly UserRepository $userRepository,
        private readonly NotificationService $notificationService,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    protected function requiredPermission(): string
    {
        return 'manageUsers';
    }

    public function behaviors(): array
    {
        return [
            ...parent::behaviors(),
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'create' => ['get', 'post'],
                ],
            ],
        ];
    }

    public function actionCreate(): string|Response
    {
        if (Yii::$app->request->isPost) {
            $title = trim((string) Yii::$app->request->post('title'));
            $message = trim((string) Yii::$app->request->post('message'));

            if ($title === '' || $message === '') {
                Yii::$app->session->setFlash('error', 'Sarlavha va xabar matnini kiriting.');

                return $this->redirect(['create']);
            }

            $customerIds = $this->userRepository->findActiveCustomerIds();

            foreach ($customerIds as $customerId) {
                $this->notificationService->notify($customerId, Notification::TYPE_ANNOUNCEMENT, $title, $message);
            }

            Yii::$app->session->setFlash('success', sprintf('%d ta mijozga bildirishnoma yuborildi.', count($customerIds)));

            return $this->redirect(['create']);
        }

        return $this->render('create', [
            'customerCount' => count($this->userRepository->findActiveCustomerIds()),
        ]);
    }
}
