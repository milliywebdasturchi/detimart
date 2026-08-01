<?php

declare(strict_types=1);

namespace backend\controllers;

use common\repositories\SourceMessageRepository;
use common\services\Translation\TranslationService;
use Yii;
use yii\data\Pagination;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\Response;

final class TranslationController extends Controller
{
    private const PAGE_SIZE = 40;

    public function __construct(
        $id,
        $module,
        private readonly SourceMessageRepository $sourceMessageRepository,
        private readonly TranslationService $translationService,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    protected function requiredPermission(): string
    {
        return 'manageTranslations';
    }

    public function behaviors(): array
    {
        return [
            ...parent::behaviors(),
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'save' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $search = Yii::$app->request->get('search');
        $search = is_string($search) && trim($search) !== '' ? trim($search) : null;

        $pagination = new Pagination([
            'totalCount' => $this->sourceMessageRepository->countAll($search),
            'defaultPageSize' => self::PAGE_SIZE,
        ]);

        return $this->render('index', [
            'entries' => $this->sourceMessageRepository->findAllOrdered($search, $pagination->limit, $pagination->offset),
            'pagination' => $pagination,
            'search' => $search,
        ]);
    }

    public function actionSave(int $id): Response
    {
        $sourceMessage = $this->sourceMessageRepository->findById($id);

        if ($sourceMessage === null) {
            throw new NotFoundHttpException('Satr topilmadi.');
        }

        $ru = (string) Yii::$app->request->post('ru', '');
        $this->translationService->save($sourceMessage, ['ru' => $ru]);

        Yii::$app->session->setFlash('success', 'Tarjima saqlandi.');

        return $this->redirect(Yii::$app->request->referrer ?: ['index']);
    }
}
