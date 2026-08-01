<?php

declare(strict_types=1);

namespace common\models;

use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int|null $brand_id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property int $sort_order
 * @property int $status
 * @property string|null $seo_title
 * @property string|null $seo_description
 * @property string|null $seo_keywords
 * @property int $created_at
 * @property int $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 *
 * @property-read Brand|null $brand
 * @property-read Category[] $categories
 * @property-read ProductVariant[] $variants
 * @property-read ProductImage[] $images
 */
class Product extends ActiveRecord
{
    public const STATUS_DELETED = 0;
    public const STATUS_INACTIVE = 9;
    public const STATUS_ACTIVE = 10;

    public static function tableName(): string
    {
        return '{{%product}}';
    }

    public function behaviors(): array
    {
        return [
            TimestampBehavior::class,
            BlameableBehavior::class,
        ];
    }

    public function rules(): array
    {
        return [
            [['name', 'slug'], 'required'],
            [['name', 'slug', 'seo_title', 'seo_keywords'], 'string', 'max' => 255],
            ['seo_description', 'string', 'max' => 512],
            ['description', 'string'],
            ['slug', 'unique'],
            ['slug', 'match', 'pattern' => '/^[a-z0-9]+(-[a-z0-9]+)*$/', 'message' => 'Slug faqat lotin harflari, raqamlar va tire (-) dan iborat bo\'lishi kerak.'],
            ['brand_id', 'exist', 'targetClass' => Brand::class, 'targetAttribute' => 'id'],
            ['sort_order', 'default', 'value' => 0],
            ['sort_order', 'integer'],
            ['status', 'default', 'value' => self::STATUS_ACTIVE],
            ['status', 'in', 'range' => [self::STATUS_ACTIVE, self::STATUS_INACTIVE, self::STATUS_DELETED]],
        ];
    }

    public function getBrand(): ActiveQuery
    {
        return $this->hasOne(Brand::class, ['id' => 'brand_id']);
    }

    public function getCategories(): ActiveQuery
    {
        return $this->hasMany(Category::class, ['id' => 'category_id'])
            ->viaTable('{{%product_category}}', ['product_id' => 'id']);
    }

    public function getVariants(): ActiveQuery
    {
        return $this->hasMany(ProductVariant::class, ['product_id' => 'id']);
    }

    public function getImages(): ActiveQuery
    {
        return $this->hasMany(ProductImage::class, ['product_id' => 'id'])->orderBy(['sort_order' => SORT_ASC]);
    }

    /**
     * The cheapest active variant's price, or null when there are no active variants.
     */
    public function getMinPrice(): ?string
    {
        $prices = [];

        foreach ($this->variants as $variant) {
            if ($variant->status === ProductVariant::STATUS_ACTIVE) {
                $prices[] = (float) $variant->getEffectivePrice();
            }
        }

        if ($prices === []) {
            return null;
        }

        return (string) min($prices);
    }

    public function hasActiveSale(): bool
    {
        foreach ($this->variants as $variant) {
            if ($variant->status === ProductVariant::STATUS_ACTIVE && $variant->hasActiveSale()) {
                return true;
            }
        }

        return false;
    }

    public function getMainImage(): ?string
    {
        return $this->images[0]->path ?? null;
    }
}
