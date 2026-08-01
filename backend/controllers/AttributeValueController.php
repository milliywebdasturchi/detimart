<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\AttributeValue;
use common\repositories\AttributeRepository;
use common\repositories\AttributeValueRepository;
use common\services\Catalog\AttributeValueService;
use Yii;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\Response;

final class AttributeValueController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly AttributeRepository $attributeRepository,
        private readonly AttributeValueRepository $attributeValueRepository,
        private readonly AttributeValueService $attributeValueService,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    protected function requiredPermission(): string
    {
        return 'manageCatalog';
    }

    public function behaviors(): array
    {
        return [
            ...parent::behaviors(),
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        return $this->render('index', [
            'attributes' => $this->attributeRepository->findAllWithValues(),
        ]);
    }

    public function actionCreate(int $attributeId): string|Response
    {
        $attribute = $this->attributeRepository->findById($attributeId);

        if ($attribute === null) {
            throw new NotFoundHttpException('Atribut topilmadi.');
        }

        $model = new AttributeValue();
        $model->attribute_id = $attribute->id;

        if ($model->load(Yii::$app->request->post()) && $this->attributeValueService->save($model)) {
            Yii::$app->session->setFlash('success', 'Qiymat qo\'shildi.');

            return $this->redirect(['index']);
        }

        return $this->render('create', [
            'model' => $model,
            'attribute' => $attribute,
        ]);
    }

    public function actionDelete(int $id): Response
    {
        $this->attributeValueService->delete($this->findModel($id));
        Yii::$app->session->setFlash('success', 'Qiymat o\'chirildi.');

        return $this->redirect(['index']);
    }

    private function findModel(int $id): AttributeValue
    {
        $model = $this->attributeValueRepository->findById($id);

        if ($model === null) {
            throw new NotFoundHttpException('Qiymat topilmadi.');
        }

        return $model;
    }
}
