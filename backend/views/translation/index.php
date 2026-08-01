<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\SourceMessage[] $entries */
/** @var yii\data\Pagination $pagination */
/** @var string|null $search */

use yii\helpers\Html;
use yii\widgets\LinkPager;

$this->title = 'Til';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="translation-index">

    <div class="card mb-3">
        <div class="card-body">
            <form method="get" class="row g-2">
                <div class="col-auto flex-grow-1">
                    <input type="text" name="search" class="form-control" placeholder="Qidirish..." value="<?= Html::encode($search ?? '') ?>">
                </div>
                <div class="col-auto">
                    <?= Html::submitButton('Qidirish', ['class' => 'btn btn-outline-primary']) ?>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped mb-0 align-middle">
                <thead>
                <tr>
                    <th style="width: 40%;">O'zbekcha (asl matn)</th>
                    <th style="width: 40%;">Ruscha tarjima</th>
                    <th class="text-end" style="width: 10%;">Amal</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($entries === []): ?>
                    <tr>
                        <td colspan="3" class="text-center text-body-secondary">Yozuvlar topilmadi.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($entries as $entry): ?>
                        <tr>
                            <td class="small"><?= Html::encode($entry->message) ?></td>
                            <td>
                                <?= Html::beginForm(['save', 'id' => $entry->id], 'post', ['class' => 'd-flex gap-2']) ?>
                                <input type="text" name="ru" class="form-control form-control-sm" value="<?= Html::encode($entry->getTranslation('ru') ?? '') ?>">
                                <?= Html::submitButton('Saqlash', ['class' => 'btn btn-sm btn-outline-success text-nowrap']) ?>
                                <?= Html::endForm() ?>
                            </td>
                            <td class="text-end">
                                <?php if (($entry->getTranslation('ru') ?? '') === ''): ?>
                                    <span class="badge text-bg-warning">Bo'sh</span>
                                <?php else: ?>
                                    <span class="badge text-bg-success">To'ldirilgan</span>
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
