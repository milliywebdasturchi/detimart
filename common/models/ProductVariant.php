<?php

declare(strict_types=1);

namespace common\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $product_id
 * @property string|null $sku
 * @property string|null $image
 * @property string $price
 * @property string|null $sale_price
 * @property int|null $sale_starts_at
 * @property int|null $sale_ends_at
 * @property int $stock_quantity
 * @property int $status
 * @property int $created_at
 * @property int $updated_at
 *
 * @property-read Product $product
 * @property-read AttributeValue[] $attributeValues
 */
class ProductVariant extends ActiveRecord
{
    public const STATUS_INACTIVE = 9;
    public const STATUS_ACTIVE = 10;

    public static function tableName(): string
    {
        return '{{%product_variant}}';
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
            [['product_id', 'price'], 'required'],
            ['product_id', 'exist', 'targetClass' => Product::class, 'targetAttribute' => 'id'],
            ['sku', 'string', 'max' => 255],
            ['sku', 'unique'],
            ['image', 'string', 'max' => 255],
            ['price', 'number', 'min' => 0],
            ['sale_price', 'number', 'min' => 0],
            [['sale_starts_at', 'sale_ends_at'], 'integer'],
            ['stock_quantity', 'default', 'value' => 0],
            ['stock_quantity', 'integer', 'min' => 0],
            ['status', 'default', 'value' => self::STATUS_ACTIVE],
            ['status', 'in', 'range' => [self::STATUS_ACTIVE, self::STATUS_INACTIVE]],
        ];
    }

    public function hasActiveSale(): bool
    {
        if ($this->sale_price === null || (float) $this->sale_price >= (float) $this->price) {
            return false;
        }

        $now = time();

        if ($this->sale_starts_at !== null && $this->sale_starts_at > $now) {
            return false;
        }

        if ($this->sale_ends_at !== null && $this->sale_ends_at < $now) {
            return false;
        }

        return true;
    }

    public function getEffectivePrice(): string
    {
        return $this->hasActiveSale() ? (string) $this->sale_price : $this->price;
    }

    public function getDiscountPercent(): ?int
    {
        if (!$this->hasActiveSale()) {
            return null;
        }

        return (int) round((1 - (float) $this->sale_price / (float) $this->price) * 100);
    }

    public function getProduct(): ActiveQuery
    {
        return $this->hasOne(Product::class, ['id' => 'product_id']);
    }

    public function getAttributeValues(): ActiveQuery
    {
        return $this->hasMany(AttributeValue::class, ['id' => 'attribute_value_id'])
            ->viaTable('{{%product_variant_value}}', ['product_variant_id' => 'id']);
    }
}
