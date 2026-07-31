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
        <nav class="mt-2" aria-label="Asosiy navigatsiya">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="navigation">
                <li class="nav-item">
                    <?= Html::a(
                        '<i class="nav-icon bi bi-speedometer2"></i><p>Boshqaruv paneli</p>',
                        ['/site/index'],
                        ['class' => 'nav-link' . $isActive('site'), 'encode' => false],
                    ) ?>
                </li>

                <li class="nav-header">SAVDO</li>

                <li class="nav-item">
                    <?= Html::a(
                        '<i class="nav-icon bi bi-receipt"></i><p>Buyurtmalar</p>',
                        ['/order/index'],
                        ['class' => 'nav-link' . $isActive('order'), 'encode' => false],
                    ) ?>
                </li>

                <li class="nav-header">KATALOG</li>

                <li class="nav-item">
                    <?= Html::a(
                        '<i class="nav-icon bi bi-box-seam"></i><p>Mahsulotlar</p>',
                        ['/product/index'],
                        ['class' => 'nav-link' . $isActive('product') . $isActive('product-variant'), 'encode' => false],
                    ) ?>
                </li>
                <li class="nav-item">
                    <?= Html::a(
                        '<i class="nav-icon bi bi-diagram-3"></i><p>Kategoriyalar</p>',
                        ['/category/index'],
                        ['class' => 'nav-link' . $isActive('category'), 'encode' => false],
                    ) ?>
                </li>
                <li class="nav-item">
                    <?= Html::a(
                        '<i class="nav-icon bi bi-tags"></i><p>Brendlar</p>',
                        ['/brand/index'],
                        ['class' => 'nav-link' . $isActive('brand'), 'encode' => false],
                    ) ?>
                </li>
                <li class="nav-item">
                    <?= Html::a(
                        '<i class="nav-icon bi bi-sliders"></i><p>Atributlar</p>',
                        ['/attribute-value/index'],
                        ['class' => 'nav-link' . $isActive('attribute-value'), 'encode' => false],
                    ) ?>
                </li>
            </ul>
        </nav>
    </div>
</aside>
