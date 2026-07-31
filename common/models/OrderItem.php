<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $order_id
 * @property int|null $product_variant_id
 * @property string $product_name
 * @property string|null $variant_label
 * @property string $price
 * @property int $quantity
 * @property string $line_total
 *
 * @property-read ProductVariant|null $productVariant
 */
class OrderItem extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%order_item}}';
    }

    public function rules(): array
    {
        return [
            [['order_id', 'product_name', 'price', 'quantity', 'line_total'], 'required'],
            [['order_id', 'product_variant_id', 'quantity'], 'integer'],
            [['product_name', 'variant_label'], 'string', 'max' => 255],
            [['price', 'line_total'], 'number', 'min' => 0],
        ];
    }

    public function getProductVariant(): ActiveQuery
    {
        return $this->hasOne(ProductVariant::class, ['id' => 'product_variant_id']);
    }
}
