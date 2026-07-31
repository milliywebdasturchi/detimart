<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * The product-level image gallery. Each variant additionally has its own single `image` column
 * on `{{%product_variant}}`.
 */
class m260731_162747_e_create_product_image_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%product_image}}', [
            'id' => $this->primaryKey(),
            'product_id' => $this->integer()->notNull(),
            'path' => $this->string()->notNull(),
            'sort_order' => $this->integer()->notNull()->defaultValue(0),
            'created_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-product_image-product_id', '{{%product_image}}', 'product_id');

        $this->addForeignKey(
            'fk-product_image-product_id',
            '{{%product_image}}',
            'product_id',
            '{{%product}}',
            'id',
            'CASCADE',
            'CASCADE',
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-product_image-product_id', '{{%product_image}}');
        $this->dropTable('{{%product_image}}');
    }
}
