<?php

declare(strict_types=1);

use yii\db\Migration;

class m260731_162747_c_create_product_variant_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%product_variant}}', [
            'id' => $this->primaryKey(),
            'product_id' => $this->integer()->notNull(),
            'sku' => $this->string()->null(),
            'image' => $this->string()->null(),
            'price' => $this->decimal(12, 2)->notNull(),
            'stock_quantity' => $this->integer()->notNull()->defaultValue(0),
            'status' => $this->smallInteger()->notNull()->defaultValue(10),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-product_variant-product_id', '{{%product_variant}}', 'product_id');
        $this->createIndex('idx-product_variant-sku', '{{%product_variant}}', 'sku', true);

        $this->addForeignKey(
            'fk-product_variant-product_id',
            '{{%product_variant}}',
            'product_id',
            '{{%product}}',
            'id',
            'CASCADE',
            'CASCADE',
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-product_variant-product_id', '{{%product_variant}}');
        $this->dropTable('{{%product_variant}}');
    }
}
