<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Banner[] $banners */

use common\models\Banner;
use yii\helpers\Html;

$this->title = 'Bannerlar';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="banner-index">

    <div class="mb-3">
        <?= Html::a('<i class="bi bi-plus-lg me-1"></i>Yangi banner', ['create'], ['class' => 'btn btn-success', 'encode' => false]) ?>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0 align-middle">
                <thead>
                <tr>
                    <th>Rasm</th>
                    <th>Sarlavha</th>
                    <th>Joyi</th>
                    <th>Tartib</th>
                    <th>Muddati</th>
                    <th>Holati</th>
                    <th class="text-end">Amallar</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($banners === []): ?>
                    <tr>
                        <td colspan="7" class="text-center text-body-secondary">Bannerlar mavjud emas.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($banners as $banner): ?>
                        <tr>
                            <td><img src="<?= Html::encode($banner->image) ?>" alt="" style="height: 40px; border-radius: 4px;"></td>
                            <td><?= Html::encode($banner->title) ?></td>
                            <td><code><?= Html::encode($banner->position) ?></code></td>
                            <td><?= $banner->sort_order ?></td>
                            <td class="small text-body-secondary">
                                <?= $banner->starts_at !== null ? Yii::$app->formatter->asDatetime($banner->starts_at, 'php:d.m.Y H:i') : '—' ?>
                                &ndash;
                                <?= $banner->ends_at !== null ? Yii::$app->formatter->asDatetime($banner->ends_at, 'php:d.m.Y H:i') : '—' ?>
                            </td>
                            <td>
                                <?php if ($banner->status === Banner::STATUS_ACTIVE): ?>
                                    <span class="badge text-bg-success">Faol</span>
                                <?php else: ?>
                                    <span class="badge text-bg-secondary">Nofaol</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <?= Html::a('Tahrirlash', ['update', 'id' => $banner->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                                <?= Html::a('O\'chirish', ['delete', 'id' => $banner->id], [
                                    'class' => 'btn btn-sm btn-outline-danger',
                                    'data' => [
                                        'method' => 'post',
                                        'confirm' => 'Ushbu bannerni o\'chirishga ishonchingiz komilmi?',
                                    ],
                                ]) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
