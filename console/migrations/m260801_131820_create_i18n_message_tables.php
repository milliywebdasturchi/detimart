<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * Standard Yii2 DbMessageSource schema (source_message + message), used to back the "Til"
 * translation management screen in the admin panel.
 */
class m260801_131820_create_i18n_message_tables extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%source_message}}', [
            'id' => $this->primaryKey(),
            'category' => $this->string(),
            'message' => $this->text(),
        ], $tableOptions);

        $this->createTable('{{%message}}', [
            'id' => $this->integer()->notNull(),
            'language' => $this->string(16)->notNull(),
            'translation' => $this->text(),
        ], $tableOptions);

        $this->addPrimaryKey('pk-message-id-language', '{{%message}}', ['id', 'language']);
        $this->createIndex('idx-message-language', '{{%message}}', 'language');
        $this->createIndex('idx-source_message-category', '{{%source_message}}', 'category');

        $this->addForeignKey(
            'fk-message-id',
            '{{%message}}',
            'id',
            '{{%source_message}}',
            'id',
            'CASCADE',
            'CASCADE',
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-message-id', '{{%message}}');
        $this->dropTable('{{%message}}');
        $this->dropTable('{{%source_message}}');
    }
}
