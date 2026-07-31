<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * Audit trail of every request/response exchanged with a payment provider (the mandatory
 * "Payment Log"). Rows are never updated or deleted.
 *
 * @property int $id
 * @property int|null $payment_id
 * @property string $provider
 * @property string $direction
 * @property string|null $method
 * @property string $payload
 * @property int $created_at
 *
 * @property-read Payment|null $payment
 */
class PaymentLog extends ActiveRecord
{
    public const DIRECTION_IN = 'in';
    public const DIRECTION_OUT = 'out';

    public static function tableName(): string
    {
        return '{{%payment_log}}';
    }

    public function rules(): array
    {
        return [
            [['provider', 'direction', 'payload'], 'required'],
            ['payment_id', 'integer'],
            ['provider', 'string', 'max' => 20],
            ['direction', 'in', 'range' => [self::DIRECTION_IN, self::DIRECTION_OUT]],
            ['method', 'string', 'max' => 50],
            ['payload', 'string'],
        ];
    }

    public function getPayment(): ActiveQuery
    {
        return $this->hasOne(Payment::class, ['id' => 'payment_id']);
    }
}
