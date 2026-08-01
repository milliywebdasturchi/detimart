<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;

$currentRoute = Yii::$app->controller->id;

$isActive = static fn (string $route): string => $currentRoute === $route ? ' active' : '';
?>
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="<?= Yii::$app->homeUrl ?>" class="brand-link">
            <i class="bi bi-shop brand-image opacity-75"></i>
            <span class="brand-text fw-semibold">DETIMART Admin</span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="<?= Yii::t('app', 'Asosiy navigatsiya') ?>">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="navigation">
                <li class="nav-item">
                    <?= Html::a(
                        '<i class="nav-icon bi bi-speedometer2"></i><p>' . Yii::t('app', 'Boshqaruv paneli') . '</p>',
                        ['/site/index'],
                        ['class' => 'nav-link' . $isActive('site'), 'encode' => false],
                    ) ?>
                </li>

                <li class="nav-header"><?= Yii::t('app', 'SAVDO') ?></li>

                <li class="nav-item">
                    <?= Html::a(
                        '<i class="nav-icon bi bi-receipt"></i><p>' . Yii::t('app', 'Buyurtmalar') . '</p>',
                        ['/order/index'],
                        ['class' => 'nav-link' . $isActive('order'), 'encode' => false],
                    ) ?>
                </li>
                <li class="nav-item">
                    <?= Html::a(
                        '<i class="nav-icon bi bi-boxes"></i><p>' . Yii::t('app', 'Ombor') . '</p>',
                        ['/warehouse/index'],
                        ['class' => 'nav-link' . $isActive('warehouse'), 'encode' => false],
                    ) ?>
                </li>
                <?php if (Yii::$app->user->can('manageReports')): ?>
                    <li class="nav-item">
                        <?= Html::a(
                            '<i class="nav-icon bi bi-bar-chart"></i><p>' . Yii::t('app', 'Hisobotlar') . '</p>',
                            ['/report/sales'],
                            ['class' => 'nav-link' . $isActive('report'), 'encode' => false],
                        ) ?>
                    </li>
                <?php endif; ?>

                <li class="nav-header"><?= Yii::t('app', 'KATALOG') ?></li>

                <li class="nav-item">
                    <?= Html::a(
                        '<i class="nav-icon bi bi-box-seam"></i><p>' . Yii::t('app', 'Mahsulotlar') . '</p>',
                        ['/product/index'],
                        ['class' => 'nav-link' . $isActive('product') . $isActive('product-variant'), 'encode' => false],
                    ) ?>
                </li>
                <li class="nav-item">
                    <?= Html::a(
                        '<i class="nav-icon bi bi-diagram-3"></i><p>' . Yii::t('app', 'Kategoriyalar') . '</p>',
                        ['/category/index'],
                        ['class' => 'nav-link' . $isActive('category'), 'encode' => false],
                    ) ?>
                </li>
                <li class="nav-item">
                    <?= Html::a(
                        '<i class="nav-icon bi bi-tags"></i><p>' . Yii::t('app', 'Brendlar') . '</p>',
                        ['/brand/index'],
                        ['class' => 'nav-link' . $isActive('brand'), 'encode' => false],
                    ) ?>
                </li>
                <li class="nav-item">
                    <?= Html::a(
                        '<i class="nav-icon bi bi-star"></i><p>' . Yii::t('app', 'Sharhlar') . '</p>',
                        ['/review/index'],
                        ['class' => 'nav-link' . $isActive('review'), 'encode' => false],
                    ) ?>
                </li>
                <li class="nav-item">
                    <?= Html::a(
                        '<i class="nav-icon bi bi-sliders"></i><p>' . Yii::t('app', 'Atributlar') . '</p>',
                        ['/attribute-value/index'],
                        ['class' => 'nav-link' . $isActive('attribute-value'), 'encode' => false],
                    ) ?>
                </li>

                <?php if (Yii::$app->user->can('manageBlog')): ?>
                    <li class="nav-header"><?= Yii::t('app', 'KONTENT') ?></li>

                    <li class="nav-item">
                        <?= Html::a(
                            '<i class="nav-icon bi bi-newspaper"></i><p>' . Yii::t('app', 'Blog') . '</p>',
                            ['/blog/index'],
                            ['class' => 'nav-link' . $isActive('blog'), 'encode' => false],
                        ) ?>
                    </li>
                <?php endif; ?>

                <?php if (Yii::$app->user->can('manageBanners') || Yii::$app->user->can('managePromoCodes')): ?>
                    <li class="nav-header"><?= Yii::t('app', 'MARKETING') ?></li>

                    <?php if (Yii::$app->user->can('manageBanners')): ?>
                        <li class="nav-item">
                            <?= Html::a(
                                '<i class="nav-icon bi bi-image"></i><p>' . Yii::t('app', 'Bannerlar') . '</p>',
                                ['/banner/index'],
                                ['class' => 'nav-link' . $isActive('banner'), 'encode' => false],
                            ) ?>
                        </li>
                    <?php endif; ?>
                    <?php if (Yii::$app->user->can('managePromoCodes')): ?>
                        <li class="nav-item">
                            <?= Html::a(
                                '<i class="nav-icon bi bi-ticket-perforated"></i><p>' . Yii::t('app', 'Promo kodlar') . '</p>',
                                ['/promo-code/index'],
                                ['class' => 'nav-link' . $isActive('promo-code'), 'encode' => false],
                            ) ?>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if (Yii::$app->user->can('manageUsers')): ?>
                    <li class="nav-header"><?= Yii::t('app', 'TIZIM') ?></li>

                    <li class="nav-item">
                        <?= Html::a(
                            '<i class="nav-icon bi bi-people"></i><p>' . Yii::t('app', 'Foydalanuvchilar') . '</p>',
                            ['/user/index'],
                            ['class' => 'nav-link' . $isActive('user'), 'encode' => false],
                        ) ?>
                    </li>
                    <li class="nav-item">
                        <?= Html::a(
                            '<i class="nav-icon bi bi-clock-history"></i><p>' . Yii::t('app', 'Kirishlar tarixi') . '</p>',
                            ['/login-history/index'],
                            ['class' => 'nav-link' . $isActive('login-history'), 'encode' => false],
                        ) ?>
                    </li>
                    <li class="nav-item">
                        <?= Html::a(
                            '<i class="nav-icon bi bi-journal-text"></i><p>' . Yii::t('app', 'Audit jurnali') . '</p>',
                            ['/audit-log/index'],
                            ['class' => 'nav-link' . $isActive('audit-log'), 'encode' => false],
                        ) ?>
                    </li>
                    <li class="nav-item">
                        <?= Html::a(
                            '<i class="nav-icon bi bi-megaphone"></i><p>' . Yii::t('app', 'Bildirishnoma yuborish') . '</p>',
                            ['/notification-broadcast/create'],
                            ['class' => 'nav-link' . $isActive('notification-broadcast'), 'encode' => false],
                        ) ?>
                    </li>
                <?php endif; ?>

                <?php if (Yii::$app->user->can('manageTranslations')): ?>
                    <li class="nav-item">
                        <?= Html::a(
                            '<i class="nav-icon bi bi-translate"></i><p>' . Yii::t('app', 'Til') . '</p>',
                            ['/translation/index'],
                            ['class' => 'nav-link' . $isActive('translation'), 'encode' => false],
                        ) ?>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</aside>
