<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $language
 * @property string|null $translation
 */
class Message extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%message}}';
    }

    public function rules(): array
    {
        return [
            [['id', 'language'], 'required'],
            ['id', 'integer'],
            ['language', 'string', 'max' => 16],
            ['translation', 'string'],
        ];
    }
}
