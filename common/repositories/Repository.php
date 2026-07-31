<?php

declare(strict_types=1);

namespace common\repositories;

use common\contracts\RepositoryInterface;
use yii\db\ActiveRecordInterface;

/**
 * Base repository built on top of an ActiveRecord model class.
 *
 * Concrete repositories declare their model via {@see self::modelClass()}; services must not
 * query ActiveRecord directly, all data access goes through a Repository.
 */
abstract class Repository implements RepositoryInterface
{
    /**
     * @return class-string<ActiveRecordInterface>
     */
    abstract protected function modelClass(): string;

    public function findById(int $id): ?ActiveRecordInterface
    {
        $class = $this->modelClass();

        return $class::findOne($id);
    }

    public function findAll(): array
    {
        $class = $this->modelClass();

        return $class::find()->all();
    }

    public function count(): int
    {
        $class = $this->modelClass();

        return (int) $class::find()->count();
    }

    public function save(ActiveRecordInterface $model): bool
    {
        return $model->save();
    }

    public function delete(ActiveRecordInterface $model): bool
    {
        return (bool) $model->delete();
    }
}
