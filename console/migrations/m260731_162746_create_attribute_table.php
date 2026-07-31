<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * `Rang`, `O'lcham`, `Yosh`, `Fasl`, `Material` — the fixed variant-dimension taxonomy.
 */
class m260731_162746_create_attribute_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%attribute}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'slug' => $this->string()->notNull(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-attribute-slug', '{{%attribute}}', 'slug', true);
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%attribute}}');
    }
}
