<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\exceptions\DomainException;
use common\repositories\CompareRepository;
use common\services\Customer\CompareService;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\Response;

final class CompareController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly CompareService $compareService,
        private readonly CompareRepository $compareRepository,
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
                    'toggle' => ['post'],
                    'clear' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        return $this->render('index', [
            'items' => $this->compareRepository->findByUser((int) Yii::$app->user->id),
        ]);
    }

    public function actionToggle(): Response
    {
        $productId = (int) Yii::$app->request->post('productId');

        try {
            $nowInList = $this->compareService->toggle((int) Yii::$app->user->id, $productId);
            Yii::$app->session->setFlash('success', $nowInList
                ? 'Mahsulot solishtirishga qo\'shildi.'
                : 'Mahsulot solishtirishdan olib tashlandi.');
        } catch (DomainException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(Yii::$app->request->referrer ?: ['index']);
    }

    public function actionClear(): Response
    {
        $this->compareService->clear((int) Yii::$app->user->id);

        return $this->redirect(['index']);
    }
}
