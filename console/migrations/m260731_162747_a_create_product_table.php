<?php

declare(strict_types=1);

use yii\db\Migration;

class m260731_162747_a_create_product_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%product}}', [
            'id' => $this->primaryKey(),
            'brand_id' => $this->integer()->null(),
            'name' => $this->string()->notNull(),
            'slug' => $this->string()->notNull(),
            'description' => $this->text()->null(),
            'sort_order' => $this->integer()->notNull()->defaultValue(0),
            'status' => $this->smallInteger()->notNull()->defaultValue(10),
            'seo_title' => $this->string()->null(),
            'seo_description' => $this->string(512)->null(),
            'seo_keywords' => $this->string()->null(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
            'created_by' => $this->integer()->null(),
            'updated_by' => $this->integer()->null(),
        ], $tableOptions);

        $this->createIndex('idx-product-status', '{{%product}}', 'status');
        $this->createIndex('idx-product-brand_id', '{{%product}}', 'brand_id');
        $this->createIndex('idx-product-slug', '{{%product}}', 'slug', true);

        $this->addForeignKey(
            'fk-product-brand_id',
            '{{%product}}',
            'brand_id',
            '{{%brand}}',
            'id',
            'SET NULL',
            'CASCADE',
        );
        $this->addForeignKey(
            'fk-product-created_by',
            '{{%product}}',
            'created_by',
            '{{%user}}',
            'id',
            'SET NULL',
            'CASCADE',
        );
        $this->addForeignKey(
            'fk-product-updated_by',
            '{{%product}}',
            'updated_by',
            '{{%user}}',
            'id',
            'SET NULL',
            'CASCADE',
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-product-updated_by', '{{%product}}');
        $this->dropForeignKey('fk-product-created_by', '{{%product}}');
        $this->dropForeignKey('fk-product-brand_id', '{{%product}}');
        $this->dropTable('{{%product}}');
    }
}
