<?php

declare(strict_types=1);

namespace common\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property int $created_at
 * @property int $updated_at
 *
 * @property-read AttributeValue[] $values
 */
class Attribute extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%attribute}}';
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
            [['name', 'slug'], 'required'],
            [['name', 'slug'], 'string', 'max' => 255],
            ['slug', 'unique'],
        ];
    }

    public function getValues(): ActiveQuery
    {
        return $this->hasMany(AttributeValue::class, ['attribute_id' => 'id'])->orderBy(['sort_order' => SORT_ASC]);
    }
}
