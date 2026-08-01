<?php

declare(strict_types=1);

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $product_id
 * @property int $user_id
 * @property int|null $order_id
 * @property int $rating
 * @property string $comment
 * @property int $status
 * @property int $created_at
 * @property int $updated_at
 *
 * @property-read Product $product
 * @property-read User $user
 */
class Review extends ActiveRecord
{
    public const STATUS_PENDING = 0;
    public const STATUS_APPROVED = 10;
    public const STATUS_REJECTED = 9;

    public static function tableName(): string
    {
        return '{{%review}}';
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
            [['product_id', 'user_id', 'rating', 'comment'], 'required'],
            [['product_id', 'user_id', 'order_id'], 'integer'],
            ['rating', 'integer', 'min' => 1, 'max' => 5],
            ['comment', 'string', 'max' => 2000],
            ['status', 'default', 'value' => self::STATUS_PENDING],
            ['status', 'in', 'range' => [self::STATUS_PENDING, self::STATUS_APPROVED, self::STATUS_REJECTED]],
        ];
    }

    public function isVerifiedPurchase(): bool
    {
        return $this->order_id !== null;
    }

    public static function statusLabel(int $status): string
    {
        return match ($status) {
            self::STATUS_PENDING => Yii::t('app', 'Kutilmoqda'),
            self::STATUS_APPROVED => Yii::t('app', 'Tasdiqlangan'),
            self::STATUS_REJECTED => Yii::t('app', 'Rad etilgan'),
            default => Yii::t('app', 'Noma\'lum'),
        };
    }

    public function getStatusLabel(): string
    {
        return self::statusLabel($this->status);
    }

    public function getProduct(): ActiveQuery
    {
        return $this->hasOne(Product::class, ['id' => 'product_id']);
    }

    public function getUser(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}
