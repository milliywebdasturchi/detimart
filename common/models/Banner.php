<?php

declare(strict_types=1);

namespace common\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $title
 * @property string $image
 * @property string|null $url
 * @property string $position
 * @property int $sort_order
 * @property int $status
 * @property int|null $starts_at
 * @property int|null $ends_at
 * @property int $created_at
 * @property int $updated_at
 */
class Banner extends ActiveRecord
{
    public const STATUS_ACTIVE = 10;
    public const STATUS_INACTIVE = 9;

    public const POSITION_HOME_SLIDER = 'home_slider';
    public const POSITION_CATEGORY_TOP = 'category_top';

    public static function tableName(): string
    {
        return '{{%banner}}';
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
            [['title', 'image', 'position'], 'required'],
            ['title', 'string', 'max' => 255],
            ['image', 'string', 'max' => 255],
            ['url', 'string', 'max' => 255],
            ['position', 'string', 'max' => 30],
            ['sort_order', 'default', 'value' => 0],
            ['sort_order', 'integer'],
            ['status', 'default', 'value' => self::STATUS_ACTIVE],
            ['status', 'in', 'range' => [self::STATUS_ACTIVE, self::STATUS_INACTIVE]],
            [['starts_at', 'ends_at'], 'integer'],
        ];
    }

    public function isCurrentlyActive(): bool
    {
        if ($this->status !== self::STATUS_ACTIVE) {
            return false;
        }

        $now = time();

        if ($this->starts_at !== null && $this->starts_at > $now) {
            return false;
        }

        if ($this->ends_at !== null && $this->ends_at < $now) {
            return false;
        }

        return true;
    }
}
