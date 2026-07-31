<?php

declare(strict_types=1);

use yii\db\Migration;

class m260801_003011_a_create_payment_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%payment}}', [
            'id' => $this->primaryKey(),
            'order_id' => $this->integer()->notNull(),
            'provider' => $this->string(20)->notNull(),
            'status' => $this->smallInteger()->notNull(),
            'amount' => $this->decimal(12, 2)->notNull(),
            'provider_transaction_id' => $this->string()->null(),
            'paid_at' => $this->integer()->null(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-payment-order_id', '{{%payment}}', 'order_id');
        $this->createIndex('idx-payment-provider_transaction_id', '{{%payment}}', 'provider_transaction_id');
        $this->createIndex('idx-payment-status', '{{%payment}}', 'status');

        $this->addForeignKey(
            'fk-payment-order_id',
            '{{%payment}}',
            'order_id',
            '{{%order}}',
            'id',
            'CASCADE',
            'CASCADE',
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-payment-order_id', '{{%payment}}');
        $this->dropTable('{{%payment}}');
    }
}
