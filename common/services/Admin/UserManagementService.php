<?php

declare(strict_types=1);

namespace common\services\Admin;

use common\exceptions\DomainException;
use common\models\User;
use common\services\Service;
use Yii;

/**
 * RBAC role and status changes for a user, made from the Admin Panel. Every change is written
 * to the admin audit log — these are exactly the sensitive actions that log exists for.
 */
final class UserManagementService extends Service
{
    public const ASSIGNABLE_ROLES = ['customer', 'manager', 'admin', 'superadmin'];

    public function __construct(
        private readonly AuditLogService $auditLogService,
        $config = [],
    ) {
        parent::__construct($config);
    }

    public function changeRole(User $targetUser, string $roleName, int $actorId): void
    {
        if (!in_array($roleName, self::ASSIGNABLE_ROLES, true)) {
            throw new DomainException("Noma'lum rol: {$roleName}");
        }

        if ((int) $targetUser->id === $actorId && $roleName !== 'superadmin') {
            throw new DomainException('O\'zingizning rolingizni pasaytira olmaysiz.');
        }

        $auth = Yii::$app->authManager;
        $previousRoles = array_keys($auth->getRolesByUser((int) $targetUser->id));

        $auth->revokeAll((int) $targetUser->id);
        $auth->assign($auth->getRole($roleName), (int) $targetUser->id);

        $this->auditLogService->log(
            $actorId,
            'user.role_changed',
            User::class,
            (int) $targetUser->id,
            sprintf(
                '%s foydalanuvchisining roli %s dan %s ga o\'zgartirildi.',
                $targetUser->username ?? $targetUser->phone ?? (string) $targetUser->id,
                $previousRoles === [] ? 'yo\'q' : implode(', ', $previousRoles),
                $roleName,
            ),
        );
    }

    public function setStatus(User $targetUser, int $status, int $actorId): void
    {
        if ((int) $targetUser->id === $actorId) {
            throw new DomainException('O\'zingizning holatingizni o\'zgartira olmaysiz.');
        }

        $targetUser->status = $status;

        if (!$targetUser->save(true, ['status'])) {
            throw new DomainException(implode(' ', $targetUser->getFirstErrors()));
        }

        $this->auditLogService->log(
            $actorId,
            'user.status_changed',
            User::class,
            (int) $targetUser->id,
            sprintf(
                '%s foydalanuvchisining holati %s ga o\'zgartirildi.',
                $targetUser->username ?? $targetUser->phone ?? (string) $targetUser->id,
                User::statusLabel($status),
            ),
        );
    }
}
