<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\BlogPost $post */

use yii\helpers\Html;

$this->title = $post->seo_title ?: $post->title;
$this->params['meta_description'] = $post->seo_description ?: $post->excerpt;
$this->params['meta_keywords'] = $post->seo_keywords;
$this->params['breadcrumbs'][] = ['label' => 'Blog', 'url' => ['/blog/index']];
$this->params['breadcrumbs'][] = $post->title;
?>
<div class="blog-view">

    <article style="max-width: 760px; margin: 0 auto;">
        <h1 class="mb-2"><?= Html::encode($post->title) ?></h1>
        <div class="text-body-secondary small mb-4">
            <?= Yii::$app->formatter->asDate($post->published_at ?? $post->created_at, 'php:d.m.Y') ?>
        </div>

        <?php if ($post->cover_image !== null): ?>
            <img src="<?= Html::encode($post->cover_image) ?>" class="img-fluid rounded mb-4" alt="<?= Html::encode($post->title) ?>">
        <?php endif; ?>

        <div class="blog-content"><?= $post->content ?></div>
    </article>

</div>
