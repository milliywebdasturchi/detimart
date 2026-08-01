<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\AdminAuditLog[] $entries */
/** @var yii\data\Pagination $pagination */

use yii\helpers\Html;
use yii\widgets\LinkPager;

$this->title = 'Admin audit jurnali';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="audit-log-index">

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead>
                <tr>
                    <th>Sana</th>
                    <th>Admin</th>
                    <th>Amal</th>
                    <th>Tavsif</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($entries === []): ?>
                    <tr>
                        <td colspan="4" class="text-center text-body-secondary">Yozuvlar mavjud emas.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($entries as $entry): ?>
                        <tr>
                            <td><?= Yii::$app->formatter->asDatetime($entry->created_at, 'php:d.m.Y H:i') ?></td>
                            <td>
                                <?php if ($entry->actor !== null): ?>
                                    <?= Html::encode($entry->actor->username ?? $entry->actor->phone) ?>
                                <?php else: ?>
                                    <span class="text-body-secondary">—</span>
                                <?php endif; ?>
                            </td>
                            <td><code><?= Html::encode($entry->action) ?></code></td>
                            <td><?= Html::encode($entry->description) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?= LinkPager::widget(['pagination' => $pagination]) ?>

</div>
