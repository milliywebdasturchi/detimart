<?php

declare(strict_types=1);

namespace common\contracts;

use yii\db\ActiveRecordInterface;

interface RepositoryInterface
{
    public function findById(int $id): ?ActiveRecordInterface;

    /**
     * @return ActiveRecordInterface[]
     */
    public function findAll(): array;

    public function count(): int;

    public function save(ActiveRecordInterface $model): bool;

    public function delete(ActiveRecordInterface $model): bool;
}
