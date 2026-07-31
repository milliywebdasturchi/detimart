<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\repositories\WishlistRepository;
use common\services\Customer\WishlistService;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\Response;

final class WishlistController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly WishlistService $wishlistService,
        private readonly WishlistRepository $wishlistRepository,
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
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        return $this->render('index', [
            'items' => $this->wishlistRepository->findByUser((int) Yii::$app->user->id),
        ]);
    }

    public function actionToggle(): Response
    {
        $productId = (int) Yii::$app->request->post('productId');
        $nowOnList = $this->wishlistService->toggle((int) Yii::$app->user->id, $productId);

        Yii::$app->session->setFlash('success', $nowOnList
            ? 'Mahsulot sevimlilarga qo\'shildi.'
            : 'Mahsulot sevimlilardan olib tashlandi.');

        return $this->redirect(Yii::$app->request->referrer ?: ['index']);
    }
}
