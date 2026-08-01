<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $product_variant_id
 * @property string $old_price
 * @property string $new_price
 * @property int|null $created_by
 * @property int $created_at
 *
 * @property-read ProductVariant $productVariant
 * @property-read User|null $author
 */
class PriceHistory extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%price_history}}';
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
