<?php

declare(strict_types=1);

use yii\db\Migration;

class m260731_144618_create_login_history_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%login_history}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->null(),
            'phone' => $this->string(20)->null(),
            'ip' => $this->string(45)->notNull(),
            'user_agent' => $this->string(512)->null(),
            'is_success' => $this->boolean()->notNull()->defaultValue(false),
            'created_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-login_history-user_id', '{{%login_history}}', 'user_id');

        $this->addForeignKey(
            'fk-login_history-user_id',
            '{{%login_history}}',
            'user_id',
            '{{%user}}',
            'id',
            'SET NULL',
            'CASCADE',
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-login_history-user_id', '{{%login_history}}');
        $this->dropTable('{{%login_history}}');
    }
}
