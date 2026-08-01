<?php

declare(strict_types=1);

namespace backend\controllers;

use common\repositories\AdminAuditLogRepository;
use yii\data\Pagination;

final class AuditLogController extends Controller
{
    private const PAGE_SIZE = 30;

    public function __construct(
        $id,
        $module,
        private readonly AdminAuditLogRepository $auditLogRepository,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    protected function requiredPermission(): string
    {
        return 'manageUsers';
    }

    public function actionIndex(): string
    {
        $pagination = new Pagination([
            'totalCount' => $this->auditLogRepository->count(),
            'defaultPageSize' => self::PAGE_SIZE,
        ]);

        return $this->render('index', [
            'entries' => $this->auditLogRepository->findRecent($pagination->limit, $pagination->offset),
            'pagination' => $pagination,
        ]);
    }
}
