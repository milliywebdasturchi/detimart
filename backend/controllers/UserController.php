<?php

declare(strict_types=1);

namespace backend\controllers;

use common\exceptions\DomainException;
use common\models\User;
use common\repositories\UserRepository;
use common\services\Admin\UserManagementService;
use Yii;
use yii\data\Pagination;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\Response;

final class UserController extends Controller
{
    private const PAGE_SIZE = 30;

    public function __construct(
        $id,
        $module,
        private readonly UserRepository $userRepository,
        private readonly UserManagementService $userManagementService,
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
                    'change-role' => ['post'],
                    'set-status' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $pagination = new Pagination([
            'totalCount' => $this->userRepository->count(),
            'defaultPageSize' => self::PAGE_SIZE,
        ]);

        $users = $this->userRepository->findAllPaginated($pagination->limit, $pagination->offset);
        $roles = [];
        foreach ($users as $user) {
            $roles[$user->id] = array_keys(Yii::$app->authManager->getRolesByUser((int) $user->id));
        }

        return $this->render('index', [
            'users' => $users,
            'roles' => $roles,
            'pagination' => $pagination,
            'assignableRoles' => UserManagementService::ASSIGNABLE_ROLES,
        ]);
    }

    public function actionChangeRole(int $id): Response
    {
        $user = $this->findModel($id);
        $role = (string) Yii::$app->request->post('role');

        try {
            $this->userManagementService->changeRole($user, $role, (int) Yii::$app->user->id);
            Yii::$app->session->setFlash('success', 'Foydalanuvchi roli yangilandi.');
        } catch (DomainException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['index']);
    }

    public function actionSetStatus(int $id): Response
    {
        $user = $this->findModel($id);
        $status = (int) Yii::$app->request->post('status');

        try {
            $this->userManagementService->setStatus($user, $status, (int) Yii::$app->user->id);
            Yii::$app->session->setFlash('success', 'Foydalanuvchi holati yangilandi.');
        } catch (DomainException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['index']);
    }

    private function findModel(int $id): User
    {
        $user = $this->userRepository->findById($id);

        if ($user === null) {
            throw new NotFoundHttpException('Foydalanuvchi topilmadi.');
        }

        return $user;
    }
}
