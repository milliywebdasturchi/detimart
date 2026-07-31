<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * Pivot table: a product can belong to more than one category ("ko'p kategoriya").
 */
class m260731_162747_b_create_product_category_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%product_category}}', [
            'product_id' => $this->integer()->notNull(),
            'category_id' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->addPrimaryKey('pk-product_category', '{{%product_category}}', ['product_id', 'category_id']);

        $this->addForeignKey(
            'fk-product_category-product_id',
            '{{%product_category}}',
            'product_id',
            '{{%product}}',
            'id',
            'CASCADE',
            'CASCADE',
        );
        $this->addForeignKey(
            'fk-product_category-category_id',
            '{{%product_category}}',
            'category_id',
            '{{%category}}',
            'id',
            'CASCADE',
            'CASCADE',
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-product_category-category_id', '{{%product_category}}');
        $this->dropForeignKey('fk-product_category-product_id', '{{%product_category}}');
        $this->dropTable('{{%product_category}}');
    }
}
