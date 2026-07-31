<?php

declare(strict_types=1);

use yii\db\Migration;

class m260731_152413_create_category_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%category}}', [
            'id' => $this->primaryKey(),
            'parent_id' => $this->integer()->null(),
            'name' => $this->string()->notNull(),
            'slug' => $this->string()->notNull(),
            'description' => $this->text()->null(),
            'image' => $this->string()->null(),
            'banner_image' => $this->string()->null(),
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

        $this->createIndex('idx-category-parent_id', '{{%category}}', 'parent_id');
        $this->createIndex('idx-category-status', '{{%category}}', 'status');
        $this->createIndex('idx-category-slug', '{{%category}}', 'slug', true);

        $this->addForeignKey(
            'fk-category-parent_id',
            '{{%category}}',
            'parent_id',
            '{{%category}}',
            'id',
            'SET NULL',
            'CASCADE',
        );
        $this->addForeignKey(
            'fk-category-created_by',
            '{{%category}}',
            'created_by',
            '{{%user}}',
            'id',
            'SET NULL',
            'CASCADE',
        );
        $this->addForeignKey(
            'fk-category-updated_by',
            '{{%category}}',
            'updated_by',
            '{{%user}}',
            'id',
            'SET NULL',
            'CASCADE',
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-category-updated_by', '{{%category}}');
        $this->dropForeignKey('fk-category-created_by', '{{%category}}');
        $this->dropForeignKey('fk-category-parent_id', '{{%category}}');
        $this->dropTable('{{%category}}');
    }
}
