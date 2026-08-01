<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use common\models\User;
use common\repositories\CartRepository;
use common\repositories\CategoryRepository;
use common\repositories\CompareRepository;
use common\repositories\NotificationRepository;
use common\repositories\WishlistRepository;
use yii\helpers\Html;
use yii\helpers\Url;

$cartRepository = Yii::$container->get(CartRepository::class);
if (Yii::$app->user->isGuest) {
    Yii::$app->session->open();
    $cart = $cartRepository->findBySession(Yii::$app->session->id);
} else {
    $cart = $cartRepository->findByUser((int) Yii::$app->user->id);
}

$wishlistCount = 0;
$compareCount = 0;
$unreadNotificationCount = 0;
if (!Yii::$app->user->isGuest) {
    $wishlistCount = count(Yii::$container->get(WishlistRepository::class)->findProductIdsByUser((int) Yii::$app->user->id));
    $compareCount = Yii::$container->get(CompareRepository::class)->countByUser((int) Yii::$app->user->id);
    $unreadNotificationCount = Yii::$container->get(NotificationRepository::class)->countUnreadByUser((int) Yii::$app->user->id);
}

$cartItemCount = 0;
$cartTotal = 0.0;
if ($cart !== null) {
    foreach ($cart->items as $item) {
        $cartItemCount += $item->quantity;
        $cartTotal += $item->getLineTotal();
    }
}

$categoryRepository = Yii::$container->get(CategoryRepository::class);
$rootCategories = $categoryRepository->findActiveRoots();

$identity = Yii::$app->user->identity;
$accountLabel = $identity instanceof User ? ($identity->full_name ?? $identity->phone ?? $identity->username) : null;
?>
<div class="shop-topbar py-1 d-none d-md-block">
    <div class="container d-flex justify-content-between align-items-center">
        <span><?= Yii::t('app', 'Bolalar kiyim-kechagi va parfyumeriyasi') ?> — DETIMART.UZ</span>
        <div class="d-flex gap-3 align-items-center">
            <div class="shop-lang-switch">
                <?= Html::a('UZ', ['/site/set-language', 'lang' => 'uz'], ['class' => Yii::$app->language === 'uz' ? 'active' : '']) ?>
                <?= Html::a('RU', ['/site/set-language', 'lang' => 'ru'], ['class' => Yii::$app->language === 'ru' ? 'active' : '']) ?>
            </div>
            <?= Html::a('<i class="bi bi-bag me-1"></i>' . Yii::t('app', 'Savat'), ['/cart/index'], ['encode' => false]) ?>
            <?php if (Yii::$app->user->isGuest): ?>
                <?= Html::a('<i class="bi bi-person me-1"></i>' . Yii::t('app', 'Kirish'), ['/auth/request-code'], ['encode' => false]) ?>
            <?php else: ?>
                <?= Html::a('<i class="bi bi-heart me-1"></i>' . Yii::t('app', 'Sevimlilar') . ($wishlistCount > 0 ? " ({$wishlistCount})" : ''), ['/wishlist/index'], ['encode' => false]) ?>
                <?= Html::a('<i class="bi bi-arrow-left-right me-1"></i>' . Yii::t('app', 'Solishtirish') . ($compareCount > 0 ? " ({$compareCount})" : ''), ['/compare/index'], ['encode' => false]) ?>
                <?= Html::a('<i class="bi bi-bell me-1"></i>' . Yii::t('app', 'Bildirishnomalar') . ($unreadNotificationCount > 0 ? " ({$unreadNotificationCount})" : ''), ['/notification/index'], ['encode' => false]) ?>
                <?= Html::a('<i class="bi bi-receipt me-1"></i>' . Yii::t('app', 'Buyurtmalarim'), ['/order/index'], ['encode' => false]) ?>
                <?= Html::a('<i class="bi bi-person-check me-1"></i>' . Html::encode($accountLabel), ['/profile/index'], ['encode' => false]) ?>
                <?= Html::a('<i class="bi bi-box-arrow-right me-1"></i>' . Yii::t('app', 'Chiqish'), ['/site/logout'], [
                    'encode' => false,
                    'data' => ['method' => 'post'],
                ]) ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<header class="shop-header">
    <div class="container d-flex align-items-center gap-3 flex-wrap">
        <a class="shop-logo" href="<?= Url::to(['/site/index']) ?>">
            DETI<span>MART</span>
            <small><?= Yii::t('app', 'BOLALAR DO\'KONI') ?></small>
        </a>

        <form class="shop-search flex-grow-1" method="get" action="<?= Url::to(['/site/search']) ?>">
            <div class="input-group">
                <input
                    type="text"
                    name="q"
                    class="form-control"
                    placeholder="<?= Yii::t('app', 'Mahsulot qidirish...') ?>"
                    value="<?= Html::encode(Yii::$app->request->get('q', '')) ?>"
                >
                <button class="btn" type="submit" aria-label="<?= Yii::t('app', 'Qidirish') ?>">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </form>

        <a class="shop-cart-summary" href="<?= Url::to(['/cart/index']) ?>">
            <i class="bi bi-bag"></i>
            <div>
                <div class="cart-count"><?= Yii::t('app', 'SAVAT') ?> (<?= $cartItemCount ?>)</div>
                <div class="cart-total"><?= Html::encode(number_format($cartTotal, 0, '.', ' ')) ?> <?= Yii::t('app', 'so\'m') ?></div>
            </div>
        </a>
    </div>
</header>

<nav class="shop-category-nav navbar navbar-expand-lg p-0">
    <div class="container">
        <button
            class="navbar-toggler text-white border-white my-2"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#shopCategoryNav"
            aria-label="<?= Yii::t('app', 'Kategoriyalarni ko\'rsatish') ?>"
        >
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="shopCategoryNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <?= Html::a(Yii::t('app', 'Bosh sahifa'), ['/site/index'], ['class' => 'nav-link']) ?>
                </li>
                <?php foreach ($rootCategories as $category): ?>
                    <li class="nav-item">
                        <?= Html::a(Html::encode($category->name), ['/category/view', 'slug' => $category->slug], ['class' => 'nav-link']) ?>
                    </li>
                <?php endforeach; ?>
                <li class="nav-item">
                    <?= Html::a(Yii::t('app', 'Blog'), ['/blog/index'], ['class' => 'nav-link']) ?>
                </li>
            </ul>
        </div>
    </div>
</nav>
