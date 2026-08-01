<?php

declare(strict_types=1);

namespace common\models;

use Yii;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * One kirim/chiqim entry against a ProductVariant's stock — the mandatory warehouse history.
 * Rows are never updated or deleted; {@see \common\services\Warehouse\StockMovementService} is
 * the only writer.
 *
 * @property int $id
 * @property int $product_variant_id
 * @property string $type
 * @property string $reason
 * @property int $quantity
 * @property int $balance_after
 * @property string|null $reference_type
 * @property int|null $reference_id
 * @property string|null $comment
 * @property int|null $created_by
 * @property int $created_at
 *
 * @property-read ProductVariant $productVariant
 * @property-read User|null $author
 */
class StockMovement extends ActiveRecord
{
    public const TYPE_IN = 'in';
    public const TYPE_OUT = 'out';

    public const REASON_PURCHASE = 'purchase';
    public const REASON_SALE = 'sale';
    public const REASON_RETURN = 'return';
    public const REASON_ADJUSTMENT = 'adjustment';
    public const REASON_CORRECTION = 'correction';
    public const REASON_ORDER_CANCELLED = 'order_cancelled';
    public const REASON_INITIAL = 'initial';
    public const REASON_IMPORT = 'import';

    public static function tableName(): string
    {
        return '{{%stock_movement}}';
    }

    public static function typeLabel(string $type): string
    {
        return match ($type) {
            self::TYPE_IN => Yii::t('app', 'Kirim'),
            self::TYPE_OUT => Yii::t('app', 'Chiqim'),
            default => $type,
        };
    }

    public static function reasonLabel(string $reason): string
    {
        return match ($reason) {
            self::REASON_PURCHASE => Yii::t('app', 'Xarid (yetkazib beruvchidan)'),
            self::REASON_SALE => Yii::t('app', 'Sotuv'),
            self::REASON_RETURN => Yii::t('app', 'Qaytarish'),
            self::REASON_ADJUSTMENT => Yii::t('app', 'Inventarizatsiya tuzatishi'),
            self::REASON_CORRECTION => Yii::t('app', 'Xato tuzatish'),
            self::REASON_ORDER_CANCELLED => Yii::t('app', 'Buyurtma bekor qilindi'),
            self::REASON_INITIAL => Yii::t('app', 'Boshlang\'ich qoldiq'),
            self::REASON_IMPORT => Yii::t('app', 'Excel import'),
            default => $reason,
        };
    }

    public function getTypeLabel(): string
    {
        return self::typeLabel($this->type);
    }

    public function getReasonLabel(): string
    {
        return self::reasonLabel($this->reason);
    }

    public function getProductVariant(): ActiveQuery
    {
        return $this->hasOne(ProductVariant::class, ['id' => 'product_variant_id']);
    }

    public function getAuthor(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }
}
