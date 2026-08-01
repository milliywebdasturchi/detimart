<?php

declare(strict_types=1);

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * A single payment attempt against an Order, made through one of the online providers
 * (Click, Payme, Paynet). Cash orders never get a Payment row.
 *
 * @property int $id
 * @property int $order_id
 * @property string $provider
 * @property int $status
 * @property string $amount
 * @property string|null $provider_transaction_id
 * @property int|null $paid_at
 * @property int $created_at
 * @property int $updated_at
 *
 * @property-read Order $order
 * @property-read PaymentLog[] $logs
 */
class Payment extends ActiveRecord
{
    public const STATUS_PENDING = 0;
    public const STATUS_PAID = 1;
    public const STATUS_FAILED = 2;
    public const STATUS_CANCELLED = 3;

    public const PROVIDER_CLICK = 'click';
    public const PROVIDER_PAYME = 'payme';
    public const PROVIDER_PAYNET = 'paynet';

    /**
     * Fired on the owning Order after a payment is confirmed by the provider.
     */
    public const EVENT_PAYMENT_SUCCESS = 'paymentSuccess';

    public static function tableName(): string
    {
        return '{{%payment}}';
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
            [['order_id', 'provider', 'status', 'amount'], 'required'],
            [['order_id', 'status', 'paid_at'], 'integer'],
            ['provider', 'in', 'range' => [self::PROVIDER_CLICK, self::PROVIDER_PAYME, self::PROVIDER_PAYNET]],
            ['amount', 'number', 'min' => 0],
            ['provider_transaction_id', 'string', 'max' => 255],
        ];
    }

    public static function statusLabel(int $status): string
    {
        return match ($status) {
            self::STATUS_PENDING => Yii::t('app', 'Kutilmoqda'),
            self::STATUS_PAID => Yii::t('app', 'To\'landi'),
            self::STATUS_FAILED => Yii::t('app', 'Muvaffaqiyatsiz'),
            self::STATUS_CANCELLED => Yii::t('app', 'Bekor qilindi'),
            default => Yii::t('app', 'Noma\'lum'),
        };
    }

    public function getStatusLabel(): string
    {
        return self::statusLabel($this->status);
    }

    public function getOrder(): ActiveQuery
    {
        return $this->hasOne(Order::class, ['id' => 'order_id']);
    }

    public function getLogs(): ActiveQuery
    {
        return $this->hasMany(PaymentLog::class, ['payment_id' => 'id'])->orderBy(['id' => SORT_DESC]);
    }
}
