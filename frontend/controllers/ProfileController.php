<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\exceptions\DomainException;
use common\models\User;
use common\services\Customer\ProfileService;
use frontend\models\ProfileForm;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

final class ProfileController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly ProfileService $profileService,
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
                    'update' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $user = $this->requireUser();

        $model = new ProfileForm();
        $model->fullName = $user->full_name ?? '';

        return $this->render('index', ['model' => $model, 'user' => $user]);
    }

    public function actionUpdate(): Response
    {
        $user = $this->requireUser();

        $model = new ProfileForm();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            try {
                $this->profileService->updateProfile($user, $model->fullName);
                Yii::$app->session->setFlash('success', 'Profil yangilandi.');
            } catch (DomainException $e) {
                Yii::$app->session->setFlash('error', $e->getMessage());
            }
        } else {
            Yii::$app->session->setFlash('error', 'Iltimos, maydonlarni to\'g\'ri to\'ldiring.');
        }

        return $this->redirect(['index']);
    }

    private function requireUser(): User
    {
        $identity = Yii::$app->user->identity;

        if (!$identity instanceof User) {
            throw new NotFoundHttpException('Foydalanuvchi topilmadi.');
        }

        return $identity;
    }
}
