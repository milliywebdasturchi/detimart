<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\models\Banner;
use common\models\Category;
use common\repositories\BannerRepository;
use common\repositories\CategoryRepository;
use common\repositories\ProductRepository;
use yii\data\Pagination;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

final class CategoryController extends Controller
{
    private const PAGE_SIZE = 12;

    public function __construct(
        $id,
        $module,
        private readonly CategoryRepository $categoryRepository,
        private readonly ProductRepository $productRepository,
        private readonly BannerRepository $bannerRepository,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    public function actionView(string $slug): string
    {
        $category = $this->categoryRepository->findBySlug($slug);

        if ($category === null || $category->status !== Category::STATUS_ACTIVE) {
            throw new NotFoundHttpException('Kategoriya topilmadi.');
        }

        $pagination = new Pagination([
            'totalCount' => $this->productRepository->countActiveByCategory((int) $category->id),
            'defaultPageSize' => self::PAGE_SIZE,
        ]);

        $products = $this->productRepository->findActiveByCategory(
            (int) $category->id,
            $pagination->limit,
            $pagination->offset,
        );

        return $this->render('view', [
            'category' => $category,
            'products' => $products,
            'pagination' => $pagination,
            'banners' => $this->bannerRepository->findActiveByPosition(Banner::POSITION_CATEGORY_TOP),
        ]);
    }
}
