<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\exceptions\DomainException;
use common\models\Order;
use common\models\User;
use common\repositories\CustomerAddressRepository;
use common\repositories\OrderRepository;
use common\services\Payment\PaymentProviderRegistry;
use common\services\Payment\PaymentService;
use common\services\Shop\CartService;
use common\services\Shop\CheckoutService;
use frontend\models\CheckoutForm;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

final class CheckoutController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly CartService $cartService,
        private readonly CheckoutService $checkoutService,
        private readonly CustomerAddressRepository $addressRepository,
        private readonly OrderRepository $orderRepository,
        private readonly PaymentService $paymentService,
        private readonly PaymentProviderRegistry $paymentProviderRegistry,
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
                    'place' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex(): string|Response
    {
        $cart = $this->cartService->resolveCurrentCart();

        if ($cart->items === []) {
            Yii::$app->session->setFlash('error', 'Savat bo\'sh, buyurtma berish uchun avval mahsulot qo\'shing.');

            return $this->redirect(['/cart/index']);
        }

        $user = $this->requireUser();
        $addresses = $this->addressRepository->findByUser((int) $user->id);

        $model = new CheckoutForm();
        $defaultAddress = $addresses[0] ?? null;

        if ($defaultAddress !== null) {
            $model->fullName = $defaultAddress->full_name;
            $model->phone = $defaultAddress->phone;
            $model->region = $defaultAddress->region;
            $model->addressLine = $defaultAddress->address_line;
        } else {
            $model->phone = $user->phone ?? '';
        }

        return $this->render('index', [
            'model' => $model,
            'cart' => $cart,
            'total' => $this->cartService->getTotal($cart),
            'addresses' => $addresses,
        ]);
    }

    public function actionPlace(): Response
    {
        $user = $this->requireUser();
        $cart = $this->cartService->resolveCurrentCart();

        $model = new CheckoutForm();

        if (!$model->load(Yii::$app->request->post()) || !$model->validate()) {
            Yii::$app->session->setFlash('error', 'Iltimos, barcha maydonlarni to\'g\'ri to\'ldiring.');

            return $this->redirect(['index']);
        }

        try {
            $order = $this->checkoutService->placeOrder(
                $user,
                $cart,
                $model->fullName,
                $model->phone,
                $model->region,
                $model->addressLine,
                $model->deliveryType,
                $model->paymentMethod,
                $model->comment,
                $model->saveAddress,
                $model->promoCode !== '' ? $model->promoCode : null,
            );
        } catch (DomainException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());

            return $this->redirect(['index']);
        }

        if ($order->payment_method === Order::PAYMENT_CASH) {
            return $this->redirect(['success', 'orderNumber' => $order->order_number]);
        }

        $provider = $this->paymentProviderRegistry->get($order->payment_method);
        $result = $this->paymentService->initiate($order, $provider);

        return $this->redirect($result->redirectUrl);
    }

    public function actionRetry(int $id): Response
    {
        $user = $this->requireUser();
        $order = $this->orderRepository->findOwnById($id, (int) $user->id);

        if ($order === null || $order->status !== Order::STATUS_PAYMENT_PENDING) {
            throw new NotFoundHttpException('Buyurtma topilmadi.');
        }

        $provider = $this->paymentProviderRegistry->get($order->payment_method);
        $result = $this->paymentService->initiate($order, $provider);

        return $this->redirect($result->redirectUrl);
    }

    public function actionSuccess(string $orderNumber): string
    {
        $order = $this->orderRepository->findByNumber($orderNumber);

        if ($order === null || $order->user_id !== (int) $this->requireUser()->id) {
            throw new NotFoundHttpException('Buyurtma topilmadi.');
        }

        return $this->render('success', ['order' => $order]);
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
