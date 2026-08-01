<?php

declare(strict_types=1);

namespace common\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $code
 * @property string $discount_type
 * @property string $discount_value
 * @property string $min_order_amount
 * @property int|null $usage_limit
 * @property int $used_count
 * @property int|null $valid_from
 * @property int|null $valid_until
 * @property int $status
 * @property int $created_at
 * @property int $updated_at
 */
class PromoCode extends ActiveRecord
{
    public const STATUS_ACTIVE = 10;
    public const STATUS_INACTIVE = 9;

    public const DISCOUNT_PERCENT = 'percent';
    public const DISCOUNT_FIXED = 'fixed';

    public static function tableName(): string
    {
        return '{{%promo_code}}';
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
            [['code', 'discount_type', 'discount_value'], 'required'],
            ['code', 'string', 'max' => 50],
            ['code', 'unique'],
            ['code', 'filter', 'filter' => 'mb_strtoupper'],
            ['discount_type', 'in', 'range' => [self::DISCOUNT_PERCENT, self::DISCOUNT_FIXED]],
            ['discount_value', 'number', 'min' => 0],
            ['min_order_amount', 'default', 'value' => 0],
            ['min_order_amount', 'number', 'min' => 0],
            ['usage_limit', 'integer', 'min' => 1],
            ['used_count', 'default', 'value' => 0],
            [['valid_from', 'valid_until'], 'integer'],
            ['status', 'default', 'value' => self::STATUS_ACTIVE],
            ['status', 'in', 'range' => [self::STATUS_ACTIVE, self::STATUS_INACTIVE]],
        ];
    }

    public function isCurrentlyValid(): bool
    {
        if ($this->status !== self::STATUS_ACTIVE) {
            return false;
        }

        $now = time();

        if ($this->valid_from !== null && $this->valid_from > $now) {
            return false;
        }

        if ($this->valid_until !== null && $this->valid_until < $now) {
            return false;
        }

        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return false;
        }

        return true;
    }

    public function calculateDiscount(float $orderTotal): float
    {
        $discount = $this->discount_type === self::DISCOUNT_PERCENT
            ? $orderTotal * ((float) $this->discount_value / 100)
            : (float) $this->discount_value;

        return min($discount, $orderTotal);
    }
}
