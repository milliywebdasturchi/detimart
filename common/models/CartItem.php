<?php

declare(strict_types=1);

namespace common\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $cart_id
 * @property int $product_variant_id
 * @property int $quantity
 * @property string $price
 * @property int $created_at
 * @property int $updated_at
 *
 * @property-read ProductVariant $productVariant
 * @property-read float $lineTotal
 */
class CartItem extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%cart_item}}';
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
            [['cart_id', 'product_variant_id', 'price'], 'required'],
            ['cart_id', 'exist', 'targetClass' => Cart::class, 'targetAttribute' => 'id'],
            ['product_variant_id', 'exist', 'targetClass' => ProductVariant::class, 'targetAttribute' => 'id'],
            ['quantity', 'default', 'value' => 1],
            ['quantity', 'integer', 'min' => 1],
            ['price', 'number', 'min' => 0],
        ];
    }

    public function getProductVariant(): ActiveQuery
    {
        return $this->hasOne(ProductVariant::class, ['id' => 'product_variant_id']);
    }

    public function getLineTotal(): float
    {
        return (float) $this->price * $this->quantity;
    }
}
