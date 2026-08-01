<?php

declare(strict_types=1);

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $order_number
 * @property int $user_id
 * @property int $status
 * @property string $full_name
 * @property string $phone
 * @property string $region
 * @property string $address_line
 * @property string $delivery_type
 * @property string $payment_method
 * @property string|null $promo_code
 * @property string|null $comment
 * @property string $items_total
 * @property string $delivery_fee
 * @property string $discount_amount
 * @property string $total
 * @property int $created_at
 * @property int $updated_at
 *
 * @property-read User $user
 * @property-read OrderItem[] $items
 * @property-read OrderStatusHistory[] $statusHistory
 * @property-read Payment[] $payments
 */
class Order extends ActiveRecord
{
    // Order jarayoni: Mahsulot -> Savat -> Manzil -> To'lov -> Tasdiqlash -> Buyurtma
    public const STATUS_CANCELLED = 0;
    public const STATUS_NEW = 10;
    public const STATUS_PAYMENT_PENDING = 20;
    public const STATUS_CONFIRMED = 30;
    public const STATUS_PROCESSING = 40;
    public const STATUS_SHIPPED = 50;
    public const STATUS_DELIVERED = 60;
    public const STATUS_RETURNED = 70;

    public const DELIVERY_COURIER = 'courier';
    public const DELIVERY_PICKUP = 'pickup';

    public const PAYMENT_CLICK = 'click';
    public const PAYMENT_PAYME = 'payme';
    public const PAYMENT_PAYNET = 'paynet';
    public const PAYMENT_CASH = 'cash';

    public static function tableName(): string
    {
        return '{{%order}}';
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
            [
                [
                    'order_number', 'user_id', 'status', 'full_name', 'phone', 'region', 'address_line',
                    'delivery_type', 'payment_method', 'items_total', 'total',
                ],
                'required',
            ],
            ['order_number', 'string', 'max' => 255],
            ['order_number', 'unique'],
            ['user_id', 'integer'],
            ['status', 'in', 'range' => self::statusList()],
            [['full_name', 'region'], 'string', 'max' => 255],
            ['phone', 'match', 'pattern' => '/^998[0-9]{9}$/'],
            ['address_line', 'string'],
            ['delivery_type', 'in', 'range' => [self::DELIVERY_COURIER, self::DELIVERY_PICKUP]],
            ['payment_method', 'in', 'range' => [
                self::PAYMENT_CLICK, self::PAYMENT_PAYME, self::PAYMENT_PAYNET, self::PAYMENT_CASH,
            ]],
            ['comment', 'string'],
            ['promo_code', 'string', 'max' => 50],
            [['items_total', 'delivery_fee', 'discount_amount', 'total'], 'number', 'min' => 0],
        ];
    }

    /**
     * @return int[]
     */
    public static function statusList(): array
    {
        return [
            self::STATUS_CANCELLED,
            self::STATUS_NEW,
            self::STATUS_PAYMENT_PENDING,
            self::STATUS_CONFIRMED,
            self::STATUS_PROCESSING,
            self::STATUS_SHIPPED,
            self::STATUS_DELIVERED,
            self::STATUS_RETURNED,
        ];
    }

    public static function statusLabel(int $status): string
    {
        return match ($status) {
            self::STATUS_CANCELLED => Yii::t('app', 'Bekor qilindi'),
            self::STATUS_NEW => Yii::t('app', 'Yangi'),
            self::STATUS_PAYMENT_PENDING => Yii::t('app', 'To\'lov kutilmoqda'),
            self::STATUS_CONFIRMED => Yii::t('app', 'Tasdiqlandi'),
            self::STATUS_PROCESSING => Yii::t('app', 'Tayyorlanmoqda'),
            self::STATUS_SHIPPED => Yii::t('app', 'Jo\'natildi'),
            self::STATUS_DELIVERED => Yii::t('app', 'Yetkazildi'),
            self::STATUS_RETURNED => Yii::t('app', 'Qaytarildi'),
            default => Yii::t('app', 'Noma\'lum'),
        };
    }

    public static function statusBadgeClass(int $status): string
    {
        return match ($status) {
            self::STATUS_CANCELLED, self::STATUS_RETURNED => 'text-bg-danger',
            self::STATUS_NEW => 'text-bg-secondary',
            self::STATUS_PAYMENT_PENDING => 'text-bg-warning',
            self::STATUS_CONFIRMED, self::STATUS_PROCESSING => 'text-bg-info',
            self::STATUS_SHIPPED => 'text-bg-primary',
            self::STATUS_DELIVERED => 'text-bg-success',
            default => 'text-bg-secondary',
        };
    }

    public function getStatusLabel(): string
    {
        return self::statusLabel($this->status);
    }

    public function getStatusBadgeClass(): string
    {
        return self::statusBadgeClass($this->status);
    }

    public function getUser(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getItems(): ActiveQuery
    {
        return $this->hasMany(OrderItem::class, ['order_id' => 'id']);
    }

    public function getStatusHistory(): ActiveQuery
    {
        return $this->hasMany(OrderStatusHistory::class, ['order_id' => 'id'])->orderBy(['created_at' => SORT_DESC]);
    }

    public function getPayments(): ActiveQuery
    {
        return $this->hasMany(Payment::class, ['order_id' => 'id'])->orderBy(['id' => SORT_DESC]);
    }
}
