<?php

declare(strict_types=1);

namespace common\services\Translation;

use common\models\Message;
use common\models\SourceMessage;
use common\services\Service;
use Yii;
use yii\i18n\DbMessageSource;

final class TranslationService extends Service
{
    /**
     * @param array<string, string> $translationsByLanguage e.g. ['ru' => '...']
     */
    public function save(SourceMessage $sourceMessage, array $translationsByLanguage): void
    {
        $transaction = Yii::$app->db->beginTransaction();

        try {
            foreach ($translationsByLanguage as $language => $text) {
                $message = Message::findOne(['id' => $sourceMessage->id, 'language' => $language]);

                if ($message === null) {
                    $message = new Message();
                    $message->id = $sourceMessage->id;
                    $message->language = $language;
                }

                $message->translation = $text;
                $message->save(false);
            }

            $transaction->commit();
        } catch (\Throwable $e) {
            $transaction->rollBack();

            throw $e;
        }

        foreach (['uz', 'ru'] as $language) {
            Yii::$app->cache->delete([DbMessageSource::class, $sourceMessage->category, $language]);
        }
    }
}
