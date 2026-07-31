<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $product_id
 * @property string $path
 * @property int $sort_order
 * @property int $created_at
 */
class ProductImage extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%product_image}}';
    }

    public function rules(): array
    {
        return [
            [['product_id', 'path'], 'required'],
            ['product_id', 'exist', 'targetClass' => Product::class, 'targetAttribute' => 'id'],
            ['path', 'string', 'max' => 255],
            ['sort_order', 'default', 'value' => 0],
            ['sort_order', 'integer'],
        ];
    }

    public function beforeSave($insert): bool
    {
        if ($insert) {
            $this->created_at = time();
        }

        return parent::beforeSave($insert);
    }
}
