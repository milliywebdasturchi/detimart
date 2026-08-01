<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\models\BlogPost;
use common\repositories\BlogPostRepository;
use yii\data\Pagination;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

final class BlogController extends Controller
{
    private const PAGE_SIZE = 9;

    public function __construct(
        $id,
        $module,
        private readonly BlogPostRepository $blogPostRepository,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    public function actionIndex(): string
    {
        $pagination = new Pagination([
            'totalCount' => $this->blogPostRepository->countPublished(),
            'defaultPageSize' => self::PAGE_SIZE,
        ]);

        return $this->render('index', [
            'posts' => $this->blogPostRepository->findPublished($pagination->limit, $pagination->offset),
            'pagination' => $pagination,
        ]);
    }

    public function actionView(string $slug): string
    {
        $post = $this->blogPostRepository->findBySlug($slug);

        if ($post === null || !$post->isPublished()) {
            throw new NotFoundHttpException('Maqola topilmadi.');
        }

        return $this->render('view', ['post' => $post]);
    }
}
