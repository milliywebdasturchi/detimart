<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;

$identity = Yii::$app->user->identity;
?>
<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="<?= Yii::t('app', 'Sidebar\'ni almashtirish') ?>">
                    <i class="bi bi-list"></i>
                </a>
            </li>
        </ul>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown">
                <a class="nav-link" href="#" id="bd-lang" aria-label="<?= Yii::t('app', 'Tilni almashtirish') ?>" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-translate"></i>
                    <span class="ms-1 text-uppercase"><?= Html::encode(Yii::$app->language) ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="bd-lang">
                    <li>
                        <?= Html::a('O\'zbekcha', ['/site/set-language', 'lang' => 'uz'], [
                            'class' => 'dropdown-item' . (Yii::$app->language === 'uz' ? ' active' : ''),
                        ]) ?>
                    </li>
                    <li>
                        <?= Html::a('Русский', ['/site/set-language', 'lang' => 'ru'], [
                            'class' => 'dropdown-item' . (Yii::$app->language === 'ru' ? ' active' : ''),
                        ]) ?>
                    </li>
                </ul>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="#" data-lte-toggle="fullscreen" aria-label="<?= Yii::t('app', 'To\'liq ekran') ?>">
                    <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                    <i data-lte-icon="minimize" class="bi bi-fullscreen-exit d-none"></i>
                </a>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link" href="#" id="bd-theme" aria-label="<?= Yii::t('app', 'Mavzuni almashtirish') ?>" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-sun-fill" data-lte-theme-icon="light"></i>
                    <i class="bi bi-moon-fill d-none" data-lte-theme-icon="dark"></i>
                    <i class="bi bi-circle-half d-none" data-lte-theme-icon="auto"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="bd-theme">
                    <li>
                        <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="light">
                            <i class="bi bi-sun-fill me-2"></i><?= Yii::t('app', 'Yorug\'') ?>
                        </button>
                    </li>
                    <li>
                        <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="dark">
                            <i class="bi bi-moon-fill me-2"></i><?= Yii::t('app', 'Qorong\'i') ?>
                        </button>
                    </li>
                    <li>
                        <button type="button" class="dropdown-item d-flex align-items-center active" data-bs-theme-value="auto">
                            <i class="bi bi-circle-half me-2"></i><?= Yii::t('app', 'Avto') ?>
                        </button>
                    </li>
                </ul>
            </li>

            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle fs-5"></i>
                    <span class="d-none d-md-inline ms-1"><?= Html::encode($identity?->username) ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li class="user-header text-bg-primary">
                        <i class="bi bi-person-circle" style="font-size: 4rem;"></i>
                        <p><?= Html::encode($identity?->username) ?></p>
                    </li>
                    <li class="user-footer">
                        <?= Html::beginForm(['/site/logout'], 'post') ?>
                        <?= Html::submitButton(Yii::t('app', 'Chiqish'), ['class' => 'btn btn-outline-danger w-100']) ?>
                        <?= Html::endForm() ?>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
