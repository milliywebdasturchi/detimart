<?php

declare(strict_types=1);

namespace common\repositories;

use common\models\User;

/**
 * @method User|null findById(int $id)
 */
final class UserRepository extends Repository
{
    protected function modelClass(): string
    {
        return User::class;
    }

    public function findByPhone(string $phone): ?User
    {
        return User::findOne(['phone' => $phone, 'status' => User::STATUS_ACTIVE]);
    }

    public function findByTelegramId(int $telegramId): ?User
    {
        return User::findOne(['telegram_id' => $telegramId, 'status' => User::STATUS_ACTIVE]);
    }

    public function createCustomerByPhone(string $phone): User
    {
        $user = new User();
        $user->phone = $phone;
        $user->status = User::STATUS_ACTIVE;
        $user->phone_verified_at = time();
        $user->generateAuthKey();
        $user->save(false);

        return $user;
    }

    /**
     * @return User[]
     */
    public function findAllPaginated(int $limit, int $offset): array
    {
        return User::find()
            ->orderBy(['id' => SORT_DESC])
            ->limit($limit)
            ->offset($offset)
            ->all();
    }

    /**
     * All active customers — the recipients of an admin broadcast notification.
     *
     * @return int[]
     */
    public function findActiveCustomerIds(): array
    {
        return User::find()
            ->select('{{%user}}.id')
            ->innerJoin('{{%auth_assignment}}', '{{%auth_assignment}}.user_id = {{%user}}.id')
            ->where(['{{%auth_assignment}}.item_name' => 'customer', '{{%user}}.status' => User::STATUS_ACTIVE])
            ->column();
    }
}
