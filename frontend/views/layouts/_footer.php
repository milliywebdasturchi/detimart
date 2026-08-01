<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use common\repositories\CategoryRepository;
use yii\helpers\Html;

$categoryRepository = Yii::$container->get(CategoryRepository::class);
$rootCategories = $categoryRepository->findActiveRoots();
?>
<footer class="shop-footer mt-auto pt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-6 col-md-3">
                <h6><?= Yii::t('app', 'Aloqa') ?></h6>
                <p class="small mb-2"><i class="bi bi-geo-alt me-2"></i><?= Yii::t('app', 'Toshkent sh., O\'zbekiston') ?></p>
                <p class="small mb-2"><i class="bi bi-telephone me-2"></i>+998 (00) 000-00-00</p>
                <p class="small mb-0"><i class="bi bi-envelope me-2"></i>info@detimart.uz</p>
            </div>
            <div class="col-6 col-md-3">
                <h6><?= Yii::t('app', 'Xarid') ?></h6>
                <ul class="list-unstyled small">
                    <?php if ($rootCategories === []): ?>
                        <li class="text-white-50"><?= Yii::t('app', 'Kategoriyalar tez orada') ?></li>
                    <?php endif; ?>
                    <?php foreach ($rootCategories as $category): ?>
                        <li class="mb-2">
                            <?= Html::a(Html::encode($category->name), ['/category/view', 'slug' => $category->slug]) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-6 col-md-3">
                <h6><?= Yii::t('app', 'Hisobim') ?></h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><?= Html::a(Yii::t('app', 'Kirish'), ['/auth/request-code']) ?></li>
                    <li class="mb-2"><?= Html::a(Yii::t('app', 'Savat'), ['/cart/index']) ?></li>
                    <li class="mb-2"><?= Html::a(Yii::t('app', 'Biz haqimizda'), ['/site/about']) ?></li>
                    <li class="mb-2"><?= Html::a(Yii::t('app', 'Aloqa'), ['/site/contact']) ?></li>
                </ul>
            </div>
            <div class="col-6 col-md-3">
                <h6><?= Yii::t('app', 'Ijtimoiy tarmoqlar') ?></h6>
                <div class="social-icons mb-4">
                    <a href="#" aria-label="Telegram"><i class="bi bi-telegram"></i></a>
                    <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                </div>
                <h6><?= Yii::t('app', 'To\'lov usullari') ?></h6>
                <p class="small mb-0">Click &middot; Payme &middot; Naqd</p>
            </div>
        </div>
    </div>

    <div class="shop-footer-bottom mt-4">
        <div class="container d-flex flex-wrap justify-content-between gap-2">
            <span>&copy; <?= date('Y') ?> DETIMART.UZ. <?= Yii::t('app', 'Barcha huquqlar himoyalangan.') ?></span>
        </div>
    </div>
</footer>
