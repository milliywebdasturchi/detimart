<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\BlogPost;
use common\repositories\BlogPostRepository;
use common\services\Content\BlogService;
use Yii;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\Response;

final class BlogController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly BlogPostRepository $blogPostRepository,
        private readonly BlogService $blogService,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    protected function requiredPermission(): string
    {
        return 'manageBlog';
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
            'posts' => $this->blogPostRepository->findAllOrdered(),
        ]);
    }

    public function actionCreate(): string|Response
    {
        $model = new BlogPost();

        if ($model->load(Yii::$app->request->post()) && $this->saveWithDate($model)) {
            Yii::$app->session->setFlash('success', 'Maqola yaratildi.');

            return $this->redirect(['index']);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $this->saveWithDate($model)) {
            Yii::$app->session->setFlash('success', 'Maqola saqlandi.');

            return $this->redirect(['index']);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete(int $id): Response
    {
        $this->blogService->delete($this->findModel($id));
        Yii::$app->session->setFlash('success', 'Maqola o\'chirildi.');

        return $this->redirect(['index']);
    }

    private function saveWithDate(BlogPost $model): bool
    {
        $post = (array) Yii::$app->request->post('BlogPost', []);
        $value = $post['published_at'] ?? null;
        $model->published_at = $value !== null && $value !== '' ? (strtotime($value) ?: null) : null;

        return $this->blogService->save($model, (int) Yii::$app->user->id);
    }

    private function findModel(int $id): BlogPost
    {
        $model = $this->blogPostRepository->findById($id);

        if ($model === null) {
            throw new NotFoundHttpException('Maqola topilmadi.');
        }

        return $model;
    }
}
