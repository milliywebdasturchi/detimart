<?php

declare(strict_types=1);

use yii\db\Migration;

class m260801_102632_create_banner_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%banner}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string()->notNull(),
            'image' => $this->string()->notNull(),
            'url' => $this->string()->null(),
            'position' => $this->string(30)->notNull()->defaultValue('home_slider'),
            'sort_order' => $this->integer()->notNull()->defaultValue(0),
            'status' => $this->smallInteger()->notNull()->defaultValue(10),
            'starts_at' => $this->integer()->null(),
            'ends_at' => $this->integer()->null(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-banner-position', '{{%banner}}', 'position');
        $this->createIndex('idx-banner-status', '{{%banner}}', 'status');
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%banner}}');
    }
}
