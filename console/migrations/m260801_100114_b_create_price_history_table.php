<?php

declare(strict_types=1);

use yii\db\Migration;

class m260801_100114_b_create_price_history_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%price_history}}', [
            'id' => $this->primaryKey(),
            'product_variant_id' => $this->integer()->notNull(),
            'old_price' => $this->decimal(12, 2)->notNull(),
            'new_price' => $this->decimal(12, 2)->notNull(),
            'created_by' => $this->integer()->null(),
            'created_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-price_history-product_variant_id', '{{%price_history}}', 'product_variant_id');

        $this->addForeignKey(
            'fk-price_history-product_variant_id',
            '{{%price_history}}',
            'product_variant_id',
            '{{%product_variant}}',
            'id',
            'CASCADE',
            'CASCADE',
        );
        $this->addForeignKey(
            'fk-price_history-created_by',
            '{{%price_history}}',
            'created_by',
            '{{%user}}',
            'id',
            'SET NULL',
            'CASCADE',
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-price_history-created_by', '{{%price_history}}');
        $this->dropForeignKey('fk-price_history-product_variant_id', '{{%price_history}}');
        $this->dropTable('{{%price_history}}');
    }
}
