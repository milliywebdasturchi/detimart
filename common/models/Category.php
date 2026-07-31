<?php

declare(strict_types=1);

namespace common\models;

use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int|null $parent_id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property string|null $image
 * @property string|null $banner_image
 * @property int $sort_order
 * @property int $status
 * @property string|null $seo_title
 * @property string|null $seo_description
 * @property string|null $seo_keywords
 * @property int $created_at
 * @property int $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 *
 * @property-read Category|null $parent
 * @property-read Category[] $children
 */
class Category extends ActiveRecord
{
    public const STATUS_DELETED = 0;
    public const STATUS_INACTIVE = 9;
    public const STATUS_ACTIVE = 10;

    public static function tableName(): string
    {
        return '{{%category}}';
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
            [['name', 'slug', 'image', 'banner_image', 'seo_title', 'seo_keywords'], 'string', 'max' => 255],
            ['seo_description', 'string', 'max' => 512],
            ['description', 'string'],
            ['slug', 'unique'],
            ['slug', 'match', 'pattern' => '/^[a-z0-9]+(-[a-z0-9]+)*$/', 'message' => 'Slug faqat lotin harflari, raqamlar va tire (-) dan iborat bo\'lishi kerak.'],
            ['parent_id', 'exist', 'targetClass' => self::class, 'targetAttribute' => 'id'],
            ['parent_id', 'validateNotOwnDescendant'],
            ['sort_order', 'default', 'value' => 0],
            ['sort_order', 'integer'],
            ['status', 'default', 'value' => self::STATUS_ACTIVE],
            ['status', 'in', 'range' => [self::STATUS_ACTIVE, self::STATUS_INACTIVE, self::STATUS_DELETED]],
        ];
    }

    public function validateNotOwnDescendant(string $attribute): void
    {
        if ($this->getIsNewRecord() || $this->$attribute === null) {
            return;
        }

        $ancestorId = $this->$attribute;
        $visited = [];

        while ($ancestorId !== null) {
            if ($ancestorId === $this->id || isset($visited[$ancestorId])) {
                $this->addError($attribute, 'Kategoriya o\'zining farzand elementiga ko\'chirilishi mumkin emas.');

                return;
            }

            $visited[$ancestorId] = true;
            $row = self::find()->select('parent_id')->where(['id' => $ancestorId])->scalar();
            $ancestorId = is_numeric($row) ? (int) $row : null;
        }
    }

    public function getParent(): ActiveQuery
    {
        return $this->hasOne(self::class, ['id' => 'parent_id']);
    }

    public function getChildren(): ActiveQuery
    {
        return $this->hasMany(self::class, ['parent_id' => 'id'])->orderBy(['sort_order' => SORT_ASC]);
    }
}
