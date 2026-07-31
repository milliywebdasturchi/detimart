<?php

declare(strict_types=1);

namespace common\services\Customer;

use common\exceptions\DomainException;
use common\models\CustomerAddress;
use common\models\User;
use common\repositories\CustomerAddressRepository;
use common\services\Service;

final class AddressService extends Service
{
    public function __construct(
        private readonly CustomerAddressRepository $addressRepository,
        $config = [],
    ) {
        parent::__construct($config);
    }

    public function create(
        User $user,
        ?string $title,
        string $fullName,
        string $phone,
        string $region,
        string $addressLine,
        bool $isDefault,
    ): CustomerAddress {
        $isFirstAddress = $this->addressRepository->findByUser((int) $user->id) === [];

        $address = new CustomerAddress();
        $address->user_id = $user->id;
        $address->title = $title !== '' ? $title : null;
        $address->full_name = $fullName;
        $address->phone = $phone;
        $address->region = $region;
        $address->address_line = $addressLine;
        $address->is_default = $isDefault || $isFirstAddress;

        if (!$address->save()) {
            throw new DomainException(implode(' ', $address->getFirstErrors()));
        }

        if ($address->is_default) {
            $this->clearOtherDefaults((int) $user->id, (int) $address->id);
        }

        return $address;
    }

    public function update(
        CustomerAddress $address,
        ?string $title,
        string $fullName,
        string $phone,
        string $region,
        string $addressLine,
        bool $isDefault,
    ): void {
        $address->title = $title !== '' ? $title : null;
        $address->full_name = $fullName;
        $address->phone = $phone;
        $address->region = $region;
        $address->address_line = $addressLine;
        $address->is_default = $isDefault || $address->is_default;

        if (!$address->save()) {
            throw new DomainException(implode(' ', $address->getFirstErrors()));
        }

        if ($address->is_default) {
            $this->clearOtherDefaults((int) $address->user_id, (int) $address->id);
        }
    }

    public function delete(CustomerAddress $address): void
    {
        $userId = (int) $address->user_id;
        $wasDefault = $address->is_default;
        $address->delete();

        if (!$wasDefault) {
            return;
        }

        $remaining = $this->addressRepository->findByUser($userId);

        if ($remaining === []) {
            return;
        }

        $next = $remaining[0];
        $next->is_default = true;
        $next->save(false, ['is_default', 'updated_at']);
    }

    private function clearOtherDefaults(int $userId, int $exceptId): void
    {
        CustomerAddress::updateAll(
            ['is_default' => false],
            ['and', ['user_id' => $userId], ['<>', 'id', $exceptId]],
        );
    }
}
