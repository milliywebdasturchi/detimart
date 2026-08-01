<?php

declare(strict_types=1);

namespace frontend\models;

use Yii;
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
            ['phone', 'match', 'pattern' => '/^998[0-9]{9}$/', 'message' => Yii::t('app', 'Telefon raqami noto\'g\'ri. Namuna: 998901234567')],
            ['region', 'string', 'max' => 255],
            ['addressLine', 'string'],
            ['isDefault', 'boolean'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'title' => Yii::t('app', 'Nomi (masalan: Uy, Ish)'),
            'fullName' => Yii::t('app', 'F.I.Sh.'),
            'phone' => Yii::t('app', 'Telefon raqami'),
            'region' => Yii::t('app', 'Viloyat / shahar'),
            'addressLine' => Yii::t('app', 'Manzil'),
            'isDefault' => Yii::t('app', 'Asosiy manzil sifatida belgilash'),
        ];
    }
}
