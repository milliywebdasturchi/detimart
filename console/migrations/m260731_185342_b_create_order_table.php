<?php

declare(strict_types=1);

use yii\db\Migration;

class m260731_185342_b_create_order_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%order}}', [
            'id' => $this->primaryKey(),
            'order_number' => $this->string()->notNull(),
            'user_id' => $this->integer()->notNull(),
            'status' => $this->smallInteger()->notNull(),
            'full_name' => $this->string()->notNull(),
            'phone' => $this->string(20)->notNull(),
            'region' => $this->string()->notNull(),
            'address_line' => $this->text()->notNull(),
            'delivery_type' => $this->string(20)->notNull(),
            'payment_method' => $this->string(20)->notNull(),
            'comment' => $this->text()->null(),
            'items_total' => $this->decimal(12, 2)->notNull(),
            'delivery_fee' => $this->decimal(12, 2)->notNull()->defaultValue(0),
            'total' => $this->decimal(12, 2)->notNull(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-order-order_number', '{{%order}}', 'order_number', true);
        $this->createIndex('idx-order-user_id', '{{%order}}', 'user_id');
        $this->createIndex('idx-order-status', '{{%order}}', 'status');

        $this->addForeignKey(
            'fk-order-user_id',
            '{{%order}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE',
            'CASCADE',
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-order-user_id', '{{%order}}');
        $this->dropTable('{{%order}}');
    }
}
