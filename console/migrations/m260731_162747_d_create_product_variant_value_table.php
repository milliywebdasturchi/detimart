<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * Pivot table: which attribute values (e.g. Rang=Qizil, O'lcham=M) define a given variant.
 */
class m260731_162747_d_create_product_variant_value_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%product_variant_value}}', [
            'product_variant_id' => $this->integer()->notNull(),
            'attribute_value_id' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->addPrimaryKey(
            'pk-product_variant_value',
            '{{%product_variant_value}}',
            ['product_variant_id', 'attribute_value_id'],
        );

        $this->addForeignKey(
            'fk-product_variant_value-product_variant_id',
            '{{%product_variant_value}}',
            'product_variant_id',
            '{{%product_variant}}',
            'id',
            'CASCADE',
            'CASCADE',
        );
        $this->addForeignKey(
            'fk-product_variant_value-attribute_value_id',
            '{{%product_variant_value}}',
            'attribute_value_id',
            '{{%attribute_value}}',
            'id',
            'CASCADE',
            'CASCADE',
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-product_variant_value-attribute_value_id', '{{%product_variant_value}}');
        $this->dropForeignKey('fk-product_variant_value-product_variant_id', '{{%product_variant_value}}');
        $this->dropTable('{{%product_variant_value}}');
    }
}
