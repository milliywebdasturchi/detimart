<?php

declare(strict_types=1);

namespace common\repositories;

use common\models\Attribute;

/**
 * @method Attribute|null findById(int $id)
 */
final class AttributeRepository extends Repository
{
    protected function modelClass(): string
    {
        return Attribute::class;
    }

    /**
     * @return Attribute[]
     */
    public function findAllWithValues(): array
    {
        return Attribute::find()
            ->with('values')
            ->orderBy(['name' => SORT_ASC])
            ->all();
    }
}
