<?php

declare(strict_types=1);

use yii\db\Migration;

class m260801_003011_b_create_payment_log_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%payment_log}}', [
            'id' => $this->primaryKey(),
            'payment_id' => $this->integer()->null(),
            'provider' => $this->string(20)->notNull(),
            'direction' => $this->string(10)->notNull(),
            'method' => $this->string(50)->null(),
            'payload' => $this->text()->notNull(),
            'created_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-payment_log-payment_id', '{{%payment_log}}', 'payment_id');

        $this->addForeignKey(
            'fk-payment_log-payment_id',
            '{{%payment_log}}',
            'payment_id',
            '{{%payment}}',
            'id',
            'SET NULL',
            'CASCADE',
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-payment_log-payment_id', '{{%payment_log}}');
        $this->dropTable('{{%payment_log}}');
    }
}
