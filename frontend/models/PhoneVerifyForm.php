<?php

declare(strict_types=1);

namespace frontend\models;

use Yii;
use yii\base\Model;

/**
 * Step 2 of phone-OTP login: the phone stays hidden in the form, only the SMS code is user input.
 */
final class PhoneVerifyForm extends Model
{
    public string $phone = '';

    public string $code = '';

    public function rules(): array
    {
        return [
            [['phone', 'code'], 'required'],
            [['phone'], 'match', 'pattern' => '/^998[0-9]{9}$/'],
            [['code'], 'match', 'pattern' => '/^[0-9]{6}$/', 'message' => Yii::t('app', 'Kod 6 ta raqamdan iborat bo\'lishi kerak.')],
        ];
    }
}
