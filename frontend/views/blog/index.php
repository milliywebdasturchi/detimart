<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\BlogPost[] $posts */
/** @var yii\data\Pagination $pagination */

use yii\helpers\Html;
use yii\widgets\LinkPager;

$this->title = 'Blog';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="blog-index">

    <h1 class="h3 mb-4"><?= Html::encode($this->title) ?></h1>

    <?php if ($posts === []): ?>
        <p class="text-body-secondary"><?= Yii::t('app', 'Hozircha maqolalar yo\'q.') ?></p>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($posts as $post): ?>
                <div class="col-md-4">
                    <div class="card h-100">
                        <?php if ($post->cover_image !== null): ?>
                            <img src="<?= Html::encode($post->cover_image) ?>" class="card-img-top" alt="<?= Html::encode($post->title) ?>" style="aspect-ratio: 16/9; object-fit: cover;">
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                <?= Html::a(Html::encode($post->title), ['view', 'slug' => $post->slug], ['class' => 'text-decoration-none text-body']) ?>
                            </h5>
                            <?php if ($post->excerpt !== null): ?>
                                <p class="card-text text-body-secondary small flex-grow-1"><?= Html::encode($post->excerpt) ?></p>
                            <?php endif; ?>
                            <div class="small text-body-secondary mt-2">
                                <?= Yii::$app->formatter->asDate($post->published_at ?? $post->created_at, 'php:d.m.Y') ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-4">
            <?= LinkPager::widget(['pagination' => $pagination]) ?>
        </div>
    <?php endif; ?>

</div>
