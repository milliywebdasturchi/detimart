<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $promo_code_id
 * @property int $order_id
 * @property int $user_id
 * @property string $discount_amount
 * @property int $created_at
 *
 * @property-read PromoCode $promoCode
 * @property-read Order $order
 * @property-read User $user
 */
class PromoCodeUsage extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%promo_code_usage}}';
    }

    public function getPromoCode(): ActiveQuery
    {
        return $this->hasOne(PromoCode::class, ['id' => 'promo_code_id']);
    }

    public function getOrder(): ActiveQuery
    {
        return $this->hasOne(Order::class, ['id' => 'order_id']);
    }

    public function getUser(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}
