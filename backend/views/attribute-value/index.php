<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Attribute[] $attributes */

use yii\helpers\Html;

$this->title = 'Atributlar';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="attribute-value-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php foreach ($attributes as $attribute): ?>
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong><?= Html::encode($attribute->name) ?></strong>
                <?= Html::a('Qiymat qo\'shish', ['create', 'attributeId' => $attribute->id], ['class' => 'btn btn-sm btn-success']) ?>
            </div>
            <div class="card-body">
                <?php if ($attribute->values === []): ?>
                    <p class="text-body-secondary mb-0">Qiymatlar mavjud emas.</p>
                <?php else: ?>
                    <?php foreach ($attribute->values as $value): ?>
                        <span class="badge text-bg-light border me-1 mb-1 p-2">
                            <?= Html::encode($value->value) ?>
                            <?= Html::a('&times;', ['delete', 'id' => $value->id], [
                                'class' => 'text-danger text-decoration-none ms-1',
                                'data' => [
                                    'method' => 'post',
                                    'confirm' => 'Ushbu qiymatni o\'chirishga ishonchingiz komilmi?',
                                ],
                            ]) ?>
                        </span>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>

</div>
