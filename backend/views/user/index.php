<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\User[] $users */
/** @var array<int, string[]> $roles */
/** @var yii\data\Pagination $pagination */
/** @var string[] $assignableRoles */

use common\models\User;
use yii\helpers\Html;
use yii\widgets\LinkPager;

$this->title = 'Foydalanuvchilar';
$this->params['breadcrumbs'][] = $this->title;

$roleLabels = [
    'customer' => 'Mijoz',
    'manager' => 'Menejer',
    'admin' => 'Admin',
    'superadmin' => 'Superadmin',
];
?>
<div class="user-index">

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0 align-middle">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Foydalanuvchi</th>
                    <th>Rol</th>
                    <th>Holati</th>
                    <th class="text-end">Amallar</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($users === []): ?>
                    <tr>
                        <td colspan="5" class="text-center text-body-secondary">Foydalanuvchilar mavjud emas.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $user): ?>
                        <?php $currentRole = $roles[$user->id][0] ?? null; ?>
                        <tr>
                            <td><?= $user->id ?></td>
                            <td>
                                <?= Html::encode($user->full_name ?? '—') ?>
                                <div class="small text-body-secondary">
                                    <?= Html::encode($user->phone ?? $user->username ?? '—') ?>
                                </div>
                            </td>
                            <td>
                                <?php if ($currentRole !== null): ?>
                                    <span class="badge text-bg-info mb-1"><?= Html::encode($roleLabels[$currentRole] ?? $currentRole) ?></span>
                                <?php else: ?>
                                    <span class="badge text-bg-secondary mb-1">Rolsiz</span>
                                <?php endif; ?>
                                <?= Html::beginForm(['change-role', 'id' => $user->id], 'post', ['class' => 'd-flex gap-1 mt-1']) ?>
                                <select name="role" class="form-select form-select-sm" style="width: auto;">
                                    <?php foreach ($assignableRoles as $role): ?>
                                        <option value="<?= $role ?>" <?= $role === $currentRole ? 'selected' : '' ?>>
                                            <?= Html::encode($roleLabels[$role] ?? $role) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?= Html::submitButton('O\'zgartirish', ['class' => 'btn btn-sm btn-outline-primary']) ?>
                                <?= Html::endForm() ?>
                            </td>
                            <td>
                                <span class="badge <?= $user->status === User::STATUS_ACTIVE ? 'text-bg-success' : 'text-bg-secondary' ?>">
                                    <?= Html::encode(User::statusLabel($user->status)) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <?php if ($user->status === User::STATUS_ACTIVE): ?>
                                    <?= Html::beginForm(['set-status', 'id' => $user->id], 'post', ['class' => 'd-inline']) ?>
                                    <?= Html::hiddenInput('status', (string) User::STATUS_INACTIVE) ?>
                                    <?= Html::submitButton('Bloklash', ['class' => 'btn btn-sm btn-outline-danger']) ?>
                                    <?= Html::endForm() ?>
                                <?php else: ?>
                                    <?= Html::beginForm(['set-status', 'id' => $user->id], 'post', ['class' => 'd-inline']) ?>
                                    <?= Html::hiddenInput('status', (string) User::STATUS_ACTIVE) ?>
                                    <?= Html::submitButton('Faollashtirish', ['class' => 'btn btn-sm btn-outline-success']) ?>
                                    <?= Html::endForm() ?>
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
