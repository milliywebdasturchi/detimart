<?php

declare(strict_types=1);

use yii\db\Migration;

class m260801_100114_a_create_stock_movement_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%stock_movement}}', [
            'id' => $this->primaryKey(),
            'product_variant_id' => $this->integer()->notNull(),
            'type' => $this->string(10)->notNull(),
            'reason' => $this->string(30)->notNull(),
            'quantity' => $this->integer()->notNull(),
            'balance_after' => $this->integer()->notNull(),
            'reference_type' => $this->string(30)->null(),
            'reference_id' => $this->integer()->null(),
            'comment' => $this->text()->null(),
            'created_by' => $this->integer()->null(),
            'created_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-stock_movement-product_variant_id', '{{%stock_movement}}', 'product_variant_id');
        $this->createIndex('idx-stock_movement-reference', '{{%stock_movement}}', ['reference_type', 'reference_id']);

        $this->addForeignKey(
            'fk-stock_movement-product_variant_id',
            '{{%stock_movement}}',
            'product_variant_id',
            '{{%product_variant}}',
            'id',
            'CASCADE',
            'CASCADE',
        );
        $this->addForeignKey(
            'fk-stock_movement-created_by',
            '{{%stock_movement}}',
            'created_by',
            '{{%user}}',
            'id',
            'SET NULL',
            'CASCADE',
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-stock_movement-created_by', '{{%stock_movement}}');
        $this->dropForeignKey('fk-stock_movement-product_variant_id', '{{%stock_movement}}');
        $this->dropTable('{{%stock_movement}}');
    }
}
