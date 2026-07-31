<?php

declare(strict_types=1);

namespace common\models;

use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property string|null $logo
 * @property int $sort_order
 * @property int $status
 * @property string|null $seo_title
 * @property string|null $seo_description
 * @property string|null $seo_keywords
 * @property int $created_at
 * @property int $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 */
class Brand extends ActiveRecord
{
    public const STATUS_DELETED = 0;
    public const STATUS_INACTIVE = 9;
    public const STATUS_ACTIVE = 10;

    public static function tableName(): string
    {
        return '{{%brand}}';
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
            [['name', 'slug', 'logo', 'seo_title', 'seo_keywords'], 'string', 'max' => 255],
            ['seo_description', 'string', 'max' => 512],
            ['description', 'string'],
            ['slug', 'unique'],
            ['slug', 'match', 'pattern' => '/^[a-z0-9]+(-[a-z0-9]+)*$/', 'message' => 'Slug faqat lotin harflari, raqamlar va tire (-) dan iborat bo\'lishi kerak.'],
            ['sort_order', 'default', 'value' => 0],
            ['sort_order', 'integer'],
            ['status', 'default', 'value' => self::STATUS_ACTIVE],
            ['status', 'in', 'range' => [self::STATUS_ACTIVE, self::STATUS_INACTIVE, self::STATUS_DELETED]],
        ];
    }
}
