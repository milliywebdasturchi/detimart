<?php

declare(strict_types=1);

use yii\db\Migration;

class m260801_010845_d_create_notification_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%notification}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'type' => $this->string(50)->notNull(),
            'title' => $this->string()->notNull(),
            'message' => $this->text()->notNull(),
            'is_read' => $this->boolean()->notNull()->defaultValue(false),
            'created_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-notification-user_id', '{{%notification}}', 'user_id');
        $this->createIndex('idx-notification-user_id-is_read', '{{%notification}}', ['user_id', 'is_read']);

        $this->addForeignKey(
            'fk-notification-user_id',
            '{{%notification}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE',
            'CASCADE',
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-notification-user_id', '{{%notification}}');
        $this->dropTable('{{%notification}}');
    }
}
