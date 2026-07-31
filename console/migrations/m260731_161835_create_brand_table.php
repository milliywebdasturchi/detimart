<?php

declare(strict_types=1);

use yii\db\Migration;

class m260731_161835_create_brand_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%brand}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'slug' => $this->string()->notNull(),
            'description' => $this->text()->null(),
            'logo' => $this->string()->null(),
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

        $this->createIndex('idx-brand-status', '{{%brand}}', 'status');
        $this->createIndex('idx-brand-slug', '{{%brand}}', 'slug', true);

        $this->addForeignKey(
            'fk-brand-created_by',
            '{{%brand}}',
            'created_by',
            '{{%user}}',
            'id',
            'SET NULL',
            'CASCADE',
        );
        $this->addForeignKey(
            'fk-brand-updated_by',
            '{{%brand}}',
            'updated_by',
            '{{%user}}',
            'id',
            'SET NULL',
            'CASCADE',
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-brand-updated_by', '{{%brand}}');
        $this->dropForeignKey('fk-brand-created_by', '{{%brand}}');
        $this->dropTable('{{%brand}}');
    }
}
