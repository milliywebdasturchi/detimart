<?php

declare(strict_types=1);

namespace common\services\Admin;

use common\models\AdminAuditLog;
use common\services\Service;

final class AuditLogService extends Service
{
    public function log(?int $actorId, string $action, string $targetType, ?int $targetId, string $description): void
    {
        $entry = new AdminAuditLog();
        $entry->actor_id = $actorId;
        $entry->action = $action;
        $entry->target_type = $targetType;
        $entry->target_id = $targetId;
        $entry->description = $description;
        $entry->created_at = time();
        $entry->save(false);
    }
}
