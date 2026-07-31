<?php

declare(strict_types=1);

namespace common\repositories;

use common\models\CustomerAddress;

/**
 * @method CustomerAddress|null findById(int $id)
 */
final class CustomerAddressRepository extends Repository
{
    protected function modelClass(): string
    {
        return CustomerAddress::class;
    }

    /**
     * @return CustomerAddress[]
     */
    public function findByUser(int $userId): array
    {
        return CustomerAddress::find()
            ->where(['user_id' => $userId])
            ->orderBy(['is_default' => SORT_DESC, 'id' => SORT_DESC])
            ->all();
    }

    public function findOwnById(int $id, int $userId): ?CustomerAddress
    {
        return CustomerAddress::findOne(['id' => $id, 'user_id' => $userId]);
    }
}
