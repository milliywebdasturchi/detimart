<?php

declare(strict_types=1);

namespace common\repositories;

use common\models\LoginHistory;

/**
 * @method LoginHistory|null findById(int $id)
 */
final class LoginHistoryRepository extends Repository
{
    protected function modelClass(): string
    {
        return LoginHistory::class;
    }

    /**
     * @return LoginHistory[]
     */
    public function findRecent(int $limit, int $offset): array
    {
        return LoginHistory::find()
            ->with('user')
            ->orderBy(['id' => SORT_DESC])
            ->limit($limit)
            ->offset($offset)
            ->all();
    }
}
