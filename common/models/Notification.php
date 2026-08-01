<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $user_id
 * @property string $type
 * @property string $title
 * @property string $message
 * @property bool $is_read
 * @property int $created_at
 */
class Notification extends ActiveRecord
{
    public const TYPE_ORDER = 'order';
    public const TYPE_PAYMENT = 'payment';
    public const TYPE_ANNOUNCEMENT = 'announcement';

    public static function tableName(): string
    {
        return '{{%notification}}';
    }

    public function rules(): array
    {
        return [
            [['user_id', 'type', 'title', 'message'], 'required'],
            ['user_id', 'integer'],
            ['type', 'string', 'max' => 50],
            ['title', 'string', 'max' => 255],
            ['message', 'string'],
            ['is_read', 'boolean'],
            ['is_read', 'default', 'value' => false],
        ];
    }
}
