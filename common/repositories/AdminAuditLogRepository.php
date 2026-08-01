<?php

declare(strict_types=1);

namespace common\repositories;

use common\models\AdminAuditLog;

/**
 * @method AdminAuditLog|null findById(int $id)
 */
final class AdminAuditLogRepository extends Repository
{
    protected function modelClass(): string
    {
        return AdminAuditLog::class;
    }

    /**
     * @return AdminAuditLog[]
     */
    public function findRecent(int $limit, int $offset): array
    {
        return AdminAuditLog::find()
            ->with('actor')
            ->orderBy(['id' => SORT_DESC])
            ->limit($limit)
            ->offset($offset)
            ->all();
    }
}
