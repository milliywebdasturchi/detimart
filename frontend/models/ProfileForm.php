<?php

declare(strict_types=1);

namespace frontend\models;

use Yii;
use yii\base\Model;

final class ProfileForm extends Model
{
    public string $fullName = '';

    public function rules(): array
    {
        return [
            ['fullName', 'string', 'max' => 255],
            ['fullName', 'trim'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'fullName' => Yii::t('app', 'F.I.Sh.'),
        ];
    }
}
