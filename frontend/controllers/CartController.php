<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\exceptions\DomainException;
use common\services\Shop\CartService;
use Yii;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\Response;

final class CartController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly CartService $cartService,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'add' => ['post'],
                    'update' => ['post'],
                    'remove' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $cart = $this->cartService->resolveCurrentCart();

        return $this->render('index', [
            'cart' => $cart,
            'total' => $this->cartService->getTotal($cart),
        ]);
    }

    public function actionAdd(): Response
    {
        $cart = $this->cartService->resolveCurrentCart();
        $variantId = (int) Yii::$app->request->post('variantId');
        $quantity = (int) Yii::$app->request->post('quantity', 1);

        try {
            $this->cartService->addItem($cart, $variantId, $quantity);
            Yii::$app->session->setFlash('success', 'Mahsulot savatga qo\'shildi.');
        } catch (DomainException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(Yii::$app->request->referrer ?: ['index']);
    }

    public function actionUpdate(): Response
    {
        $cart = $this->cartService->resolveCurrentCart();
        $itemId = (int) Yii::$app->request->post('itemId');
        $quantity = (int) Yii::$app->request->post('quantity');

        try {
            $this->cartService->updateQuantity($cart, $itemId, $quantity);
        } catch (DomainException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['index']);
    }

    public function actionRemove(): Response
    {
        $cart = $this->cartService->resolveCurrentCart();
        $itemId = (int) Yii::$app->request->post('itemId');

        try {
            $this->cartService->removeItem($cart, $itemId);
        } catch (DomainException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['index']);
    }
}
