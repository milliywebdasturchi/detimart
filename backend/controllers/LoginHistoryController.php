<?php

declare(strict_types=1);

namespace backend\controllers;

use common\repositories\LoginHistoryRepository;
use yii\data\Pagination;

final class LoginHistoryController extends Controller
{
    private const PAGE_SIZE = 30;

    public function __construct(
        $id,
        $module,
        private readonly LoginHistoryRepository $loginHistoryRepository,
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
            'totalCount' => $this->loginHistoryRepository->count(),
            'defaultPageSize' => self::PAGE_SIZE,
        ]);

        return $this->render('index', [
            'entries' => $this->loginHistoryRepository->findRecent($pagination->limit, $pagination->offset),
            'pagination' => $pagination,
        ]);
    }
}
