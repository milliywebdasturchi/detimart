<?php

declare(strict_types=1);

namespace common\repositories;

use common\models\SourceMessage;
use yii\db\ActiveQuery;

/**
 * @method SourceMessage|null findById(int $id)
 */
final class SourceMessageRepository extends Repository
{
    protected function modelClass(): string
    {
        return SourceMessage::class;
    }

    /**
     * @return SourceMessage[]
     */
    public function findAllOrdered(?string $search, int $limit, int $offset): array
    {
        $query = SourceMessage::find()->with('translations')->orderBy(['id' => SORT_ASC]);
        $this->applySearch($query, $search);

        return $query->limit($limit)->offset($offset)->all();
    }

    public function countAll(?string $search): int
    {
        $query = SourceMessage::find();
        $this->applySearch($query, $search);

        return (int) $query->count();
    }

    private function applySearch(ActiveQuery $query, ?string $search): void
    {
        if ($search === null || trim($search) === '') {
            return;
        }

        $query->andWhere(['like', 'message', $search]);
    }
}
