<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * `product_name`/`variant_label`/`price` are snapshots taken at checkout time so an order stays
 * historically accurate even if the product is later renamed, repriced, or deleted.
 */
class m260731_185342_c_create_order_item_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%order_item}}', [
            'id' => $this->primaryKey(),
            'order_id' => $this->integer()->notNull(),
            'product_variant_id' => $this->integer()->null(),
            'product_name' => $this->string()->notNull(),
            'variant_label' => $this->string()->null(),
            'price' => $this->decimal(12, 2)->notNull(),
            'quantity' => $this->integer()->notNull(),
            'line_total' => $this->decimal(12, 2)->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-order_item-order_id', '{{%order_item}}', 'order_id');

        $this->addForeignKey(
            'fk-order_item-order_id',
            '{{%order_item}}',
            'order_id',
            '{{%order}}',
            'id',
            'CASCADE',
            'CASCADE',
        );
        $this->addForeignKey(
            'fk-order_item-product_variant_id',
            '{{%order_item}}',
            'product_variant_id',
            '{{%product_variant}}',
            'id',
            'SET NULL',
            'CASCADE',
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-order_item-product_variant_id', '{{%order_item}}');
        $this->dropForeignKey('fk-order_item-order_id', '{{%order_item}}');
        $this->dropTable('{{%order_item}}');
    }
}
