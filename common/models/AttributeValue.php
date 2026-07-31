<?php

declare(strict_types=1);

namespace common\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $attribute_id
 * @property string $value
 * @property string $slug
 * @property int $sort_order
 * @property int $created_at
 * @property int $updated_at
 */
class AttributeValue extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%attribute_value}}';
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
            [['attribute_id', 'value', 'slug'], 'required'],
            ['attribute_id', 'exist', 'targetClass' => Attribute::class, 'targetAttribute' => 'id'],
            [['value', 'slug'], 'string', 'max' => 255],
            ['slug', 'unique', 'targetAttribute' => ['attribute_id', 'slug']],
            ['sort_order', 'default', 'value' => 0],
            ['sort_order', 'integer'],
        ];
    }
}
