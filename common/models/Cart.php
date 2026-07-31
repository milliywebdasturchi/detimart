<?php

declare(strict_types=1);

namespace common\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string|null $session_id
 * @property int $created_at
 * @property int $updated_at
 *
 * @property-read CartItem[] $items
 */
class Cart extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%cart}}';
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
            [['user_id', 'session_id'], 'default', 'value' => null],
            ['user_id', 'integer'],
            ['session_id', 'string', 'max' => 255],
        ];
    }

    public function getItems(): ActiveQuery
    {
        return $this->hasMany(CartItem::class, ['cart_id' => 'id'])->with('productVariant.product');
    }
}
