<?php

declare(strict_types=1);

namespace common\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $user_id
 * @property string|null $title
 * @property string $full_name
 * @property string $phone
 * @property string $region
 * @property string $address_line
 * @property bool $is_default
 * @property int $created_at
 * @property int $updated_at
 */
class CustomerAddress extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%customer_address}}';
    }

    public function behaviors(): array
    {
        return [
            TimestampBehavior::class,
        ];
    }

    public function rules(): array
    {
        return [
            [['user_id', 'full_name', 'phone', 'region', 'address_line'], 'required'],
            ['user_id', 'integer'],
            ['title', 'string', 'max' => 255],
            ['full_name', 'string', 'max' => 255],
            ['phone', 'match', 'pattern' => '/^998[0-9]{9}$/'],
            ['region', 'string', 'max' => 255],
            ['address_line', 'string'],
            ['is_default', 'boolean'],
            ['is_default', 'default', 'value' => false],
        ];
    }
}
