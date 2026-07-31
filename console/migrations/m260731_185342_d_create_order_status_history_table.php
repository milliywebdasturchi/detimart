<?php

declare(strict_types=1);

use yii\db\Migration;

class m260731_185342_d_create_order_status_history_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%order_status_history}}', [
            'id' => $this->primaryKey(),
            'order_id' => $this->integer()->notNull(),
            'status' => $this->smallInteger()->notNull(),
            'comment' => $this->string(512)->null(),
            'created_by' => $this->integer()->null(),
            'created_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-order_status_history-order_id', '{{%order_status_history}}', 'order_id');

        $this->addForeignKey(
            'fk-order_status_history-order_id',
            '{{%order_status_history}}',
            'order_id',
            '{{%order}}',
            'id',
            'CASCADE',
            'CASCADE',
        );
        $this->addForeignKey(
            'fk-order_status_history-created_by',
            '{{%order_status_history}}',
            'created_by',
            '{{%user}}',
            'id',
            'SET NULL',
            'CASCADE',
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-order_status_history-created_by', '{{%order_status_history}}');
        $this->dropForeignKey('fk-order_status_history-order_id', '{{%order_status_history}}');
        $this->dropTable('{{%order_status_history}}');
    }
}
