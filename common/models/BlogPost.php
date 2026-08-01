<?php

declare(strict_types=1);

namespace common\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string|null $excerpt
 * @property string $content
 * @property string|null $cover_image
 * @property int $status
 * @property string|null $seo_title
 * @property string|null $seo_description
 * @property string|null $seo_keywords
 * @property int|null $published_at
 * @property int|null $created_by
 * @property int $created_at
 * @property int $updated_at
 *
 * @property-read User|null $author
 */
class BlogPost extends ActiveRecord
{
    public const STATUS_DRAFT = 9;
    public const STATUS_PUBLISHED = 10;

    public static function tableName(): string
    {
        return '{{%blog_post}}';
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
            [['title', 'slug', 'content'], 'required'],
            ['title', 'string', 'max' => 255],
            ['slug', 'string', 'max' => 255],
            ['slug', 'unique'],
            ['excerpt', 'string', 'max' => 500],
            ['content', 'string'],
            ['cover_image', 'string', 'max' => 255],
            ['status', 'default', 'value' => self::STATUS_DRAFT],
            ['status', 'in', 'range' => [self::STATUS_DRAFT, self::STATUS_PUBLISHED]],
            [['seo_title', 'seo_description', 'seo_keywords'], 'string', 'max' => 255],
            ['published_at', 'integer'],
        ];
    }

    public function isPublished(): bool
    {
        if ($this->status !== self::STATUS_PUBLISHED) {
            return false;
        }

        return $this->published_at === null || $this->published_at <= time();
    }

    public function getAuthor(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }
}
