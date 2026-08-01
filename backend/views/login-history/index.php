<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\LoginHistory[] $entries */
/** @var yii\data\Pagination $pagination */

use yii\helpers\Html;
use yii\widgets\LinkPager;

$this->title = 'Kirishlar tarixi';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="login-history-index">

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead>
                <tr>
                    <th>Sana</th>
                    <th>Foydalanuvchi</th>
                    <th>Turi</th>
                    <th>IP manzil</th>
                    <th>Holati</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($entries === []): ?>
                    <tr>
                        <td colspan="5" class="text-center text-body-secondary">Yozuvlar mavjud emas.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($entries as $entry): ?>
                        <tr>
                            <td><?= Yii::$app->formatter->asDatetime($entry->created_at, 'php:d.m.Y H:i') ?></td>
                            <td>
                                <?php if ($entry->user !== null): ?>
                                    <?= Html::encode($entry->user->full_name ?? $entry->user->phone ?? $entry->user->username) ?>
                                <?php else: ?>
                                    <span class="text-body-secondary">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($entry->username !== null): ?>
                                    <span class="badge text-bg-secondary">Admin: <?= Html::encode($entry->username) ?></span>
                                <?php else: ?>
                                    <span class="badge text-bg-light border">Telefon: <?= Html::encode($entry->phone) ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?= Html::encode($entry->ip) ?></td>
                            <td>
                                <?php if ($entry->is_success): ?>
                                    <span class="badge text-bg-success">Muvaffaqiyatli</span>
                                <?php else: ?>
                                    <span class="badge text-bg-danger">Muvaffaqiyatsiz</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?= LinkPager::widget(['pagination' => $pagination]) ?>

</div>
