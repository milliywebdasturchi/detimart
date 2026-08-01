<?php

declare(strict_types=1);

use yii\db\Migration;

class m260801_110734_a_create_blog_post_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%blog_post}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string()->notNull(),
            'slug' => $this->string()->notNull(),
            'excerpt' => $this->text()->null(),
            'content' => $this->text()->notNull(),
            'cover_image' => $this->string()->null(),
            'status' => $this->smallInteger()->notNull()->defaultValue(9),
            'seo_title' => $this->string()->null(),
            'seo_description' => $this->string()->null(),
            'seo_keywords' => $this->string()->null(),
            'published_at' => $this->integer()->null(),
            'created_by' => $this->integer()->null(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-blog_post-slug', '{{%blog_post}}', 'slug', true);
        $this->createIndex('idx-blog_post-status', '{{%blog_post}}', 'status');

        $this->addForeignKey(
            'fk-blog_post-created_by',
            '{{%blog_post}}',
            'created_by',
            '{{%user}}',
            'id',
            'SET NULL',
            'CASCADE',
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-blog_post-created_by', '{{%blog_post}}');
        $this->dropTable('{{%blog_post}}');
    }
}
