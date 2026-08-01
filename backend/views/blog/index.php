<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\BlogPost[] $posts */

use common\models\BlogPost;
use yii\helpers\Html;

$this->title = 'Blog';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="blog-index">

    <div class="mb-3">
        <?= Html::a('<i class="bi bi-plus-lg me-1"></i>Yangi maqola', ['create'], ['class' => 'btn btn-success', 'encode' => false]) ?>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0 align-middle">
                <thead>
                <tr>
                    <th>Sarlavha</th>
                    <th>Slug</th>
                    <th>Muallif</th>
                    <th>Holati</th>
                    <th class="text-end">Amallar</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($posts === []): ?>
                    <tr>
                        <td colspan="5" class="text-center text-body-secondary">Maqolalar mavjud emas.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($posts as $post): ?>
                        <tr>
                            <td><?= Html::encode($post->title) ?></td>
                            <td><code><?= Html::encode($post->slug) ?></code></td>
                            <td><?= $post->author !== null ? Html::encode($post->author->username ?? $post->author->phone) : '—' ?></td>
                            <td>
                                <?php if ($post->status === BlogPost::STATUS_PUBLISHED): ?>
                                    <span class="badge text-bg-success">Chop etilgan</span>
                                <?php else: ?>
                                    <span class="badge text-bg-secondary">Qoralama</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <?= Html::a('Tahrirlash', ['update', 'id' => $post->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                                <?= Html::a('O\'chirish', ['delete', 'id' => $post->id], [
                                    'class' => 'btn btn-sm btn-outline-danger',
                                    'data' => ['method' => 'post', 'confirm' => 'Ushbu maqolani o\'chirishga ishonchingiz komilmi?'],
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
