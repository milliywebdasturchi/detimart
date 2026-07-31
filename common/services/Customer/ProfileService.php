<?php

declare(strict_types=1);

namespace common\services\Customer;

use common\exceptions\DomainException;
use common\models\User;
use common\services\Service;

final class ProfileService extends Service
{
    public function updateProfile(User $user, string $fullName): void
    {
        $user->full_name = $fullName !== '' ? $fullName : null;

        if (!$user->save(true, ['full_name', 'updated_at'])) {
            throw new DomainException(implode(' ', $user->getFirstErrors()));
        }
    }
}
