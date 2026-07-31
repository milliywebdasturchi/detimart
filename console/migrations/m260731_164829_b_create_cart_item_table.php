<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * `price` snapshots the variant price at the moment it was added, so later price changes don't
 * silently change what's already sitting in a customer's cart.
 */
class m260731_164829_b_create_cart_item_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%cart_item}}', [
            'id' => $this->primaryKey(),
            'cart_id' => $this->integer()->notNull(),
            'product_variant_id' => $this->integer()->notNull(),
            'quantity' => $this->integer()->notNull()->defaultValue(1),
            'price' => $this->decimal(12, 2)->notNull(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex(
            'idx-cart_item-cart_id-product_variant_id',
            '{{%cart_item}}',
            ['cart_id', 'product_variant_id'],
            true,
        );

        $this->addForeignKey(
            'fk-cart_item-cart_id',
            '{{%cart_item}}',
            'cart_id',
            '{{%cart}}',
            'id',
            'CASCADE',
            'CASCADE',
        );
        $this->addForeignKey(
            'fk-cart_item-product_variant_id',
            '{{%cart_item}}',
            'product_variant_id',
            '{{%product_variant}}',
            'id',
            'CASCADE',
            'CASCADE',
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-cart_item-product_variant_id', '{{%cart_item}}');
        $this->dropForeignKey('fk-cart_item-cart_id', '{{%cart_item}}');
        $this->dropTable('{{%cart_item}}');
    }
}
