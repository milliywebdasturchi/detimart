<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\exceptions\DomainException;
use common\models\CustomerAddress;
use common\models\User;
use common\repositories\CustomerAddressRepository;
use common\services\Customer\AddressService;
use frontend\models\AddressForm;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

final class AddressController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly AddressService $addressService,
        private readonly CustomerAddressRepository $addressRepository,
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
                    'create' => ['post'],
                    'update' => ['post'],
                    'delete' => ['post'],
                    'set-default' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $user = $this->requireUser();

        return $this->render('index', [
            'addresses' => $this->addressRepository->findByUser((int) $user->id),
            'model' => new AddressForm(),
        ]);
    }

    public function actionCreate(): Response
    {
        $user = $this->requireUser();
        $model = new AddressForm();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            try {
                $this->addressService->create(
                    $user,
                    $model->title,
                    $model->fullName,
                    $model->phone,
                    $model->region,
                    $model->addressLine,
                    $model->isDefault,
                );
                Yii::$app->session->setFlash('success', 'Manzil qo\'shildi.');
            } catch (DomainException $e) {
                Yii::$app->session->setFlash('error', $e->getMessage());
            }
        } else {
            Yii::$app->session->setFlash('error', 'Iltimos, maydonlarni to\'g\'ri to\'ldiring.');
        }

        return $this->redirect(['index']);
    }

    public function actionUpdate(int $id): Response
    {
        $address = $this->findOwnAddress($id);
        $model = new AddressForm();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            try {
                $this->addressService->update(
                    $address,
                    $model->title,
                    $model->fullName,
                    $model->phone,
                    $model->region,
                    $model->addressLine,
                    $model->isDefault,
                );
                Yii::$app->session->setFlash('success', 'Manzil yangilandi.');
            } catch (DomainException $e) {
                Yii::$app->session->setFlash('error', $e->getMessage());
            }
        } else {
            Yii::$app->session->setFlash('error', 'Iltimos, maydonlarni to\'g\'ri to\'ldiring.');
        }

        return $this->redirect(['index']);
    }

    public function actionDelete(int $id): Response
    {
        $address = $this->findOwnAddress($id);
        $this->addressService->delete($address);
        Yii::$app->session->setFlash('success', 'Manzil o\'chirildi.');

        return $this->redirect(['index']);
    }

    public function actionSetDefault(int $id): Response
    {
        $address = $this->findOwnAddress($id);
        $this->addressService->update(
            $address,
            $address->title,
            $address->full_name,
            $address->phone,
            $address->region,
            $address->address_line,
            true,
        );
        Yii::$app->session->setFlash('success', 'Asosiy manzil o\'zgartirildi.');

        return $this->redirect(['index']);
    }

    private function findOwnAddress(int $id): CustomerAddress
    {
        $user = $this->requireUser();
        $address = $this->addressRepository->findOwnById($id, (int) $user->id);

        if ($address === null) {
            throw new NotFoundHttpException('Manzil topilmadi.');
        }

        return $address;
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
