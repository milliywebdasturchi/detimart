<?php

declare(strict_types=1);

namespace frontend\models;

use Yii;
use yii\base\Model;

/**
 * Step 1 of phone-OTP login: collects and normalizes the phone number.
 */
final class PhoneRequestForm extends Model
{
    public string $phone = '';

    public function rules(): array
    {
        return [
            [['phone'], 'required'],
            [['phone'], 'filter', 'filter' => [self::class, 'normalize']],
            [['phone'], 'match', 'pattern' => '/^998[0-9]{9}$/', 'message' => Yii::t('app', 'Telefon raqami noto\'g\'ri. Namuna: 998901234567')],
        ];
    }

    public static function normalize(string $phone): string
    {
        return preg_replace('/\D+/', '', $phone) ?? '';
    }
}
