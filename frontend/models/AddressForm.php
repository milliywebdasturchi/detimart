<?php

declare(strict_types=1);

namespace frontend\models;

use yii\base\Model;

final class AddressForm extends Model
{
    public string $title = '';

    public string $fullName = '';

    public string $phone = '';

    public string $region = '';

    public string $addressLine = '';

    public bool $isDefault = false;

    public function rules(): array
    {
        return [
            [['fullName', 'phone', 'region', 'addressLine'], 'required'],
            ['title', 'string', 'max' => 255],
            ['fullName', 'string', 'max' => 255],
            ['phone', 'match', 'pattern' => '/^998[0-9]{9}$/', 'message' => 'Telefon raqami noto\'g\'ri. Namuna: 998901234567'],
            ['region', 'string', 'max' => 255],
            ['addressLine', 'string'],
            ['isDefault', 'boolean'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'title' => 'Nomi (masalan: Uy, Ish)',
            'fullName' => 'F.I.Sh.',
            'phone' => 'Telefon raqami',
            'region' => 'Viloyat / shahar',
            'addressLine' => 'Manzil',
            'isDefault' => 'Asosiy manzil sifatida belgilash',
        ];
    }
}
