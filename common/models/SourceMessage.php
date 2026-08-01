<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * A translatable string as it appears in the source code (uz, since that's `sourceLanguage`).
 * Populated by {@see \Yii::t()} calls throughout the app; edited via the admin "Til" screen.
 *
 * @property int $id
 * @property string|null $category
 * @property string|null $message
 *
 * @property-read Message[] $translations
 */
class SourceMessage extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%source_message}}';
    }

    public function getTranslations(): ActiveQuery
    {
        return $this->hasMany(Message::class, ['id' => 'id']);
    }

    public function getTranslation(string $language): ?string
    {
        foreach ($this->translations as $translation) {
            if ($translation->language === $language) {
                return $translation->translation;
            }
        }

        return null;
    }
}
