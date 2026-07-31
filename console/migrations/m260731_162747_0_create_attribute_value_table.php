<?php

declare(strict_types=1);

use yii\db\Migration;

class m260731_162747_0_create_attribute_value_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%attribute_value}}', [
            'id' => $this->primaryKey(),
            'attribute_id' => $this->integer()->notNull(),
            'value' => $this->string()->notNull(),
            'slug' => $this->string()->notNull(),
            'sort_order' => $this->integer()->notNull()->defaultValue(0),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-attribute_value-attribute_id-slug', '{{%attribute_value}}', ['attribute_id', 'slug'], true);

        $this->addForeignKey(
            'fk-attribute_value-attribute_id',
            '{{%attribute_value}}',
            'attribute_id',
            '{{%attribute}}',
            'id',
            'CASCADE',
            'CASCADE',
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-attribute_value-attribute_id', '{{%attribute_value}}');
        $this->dropTable('{{%attribute_value}}');
    }
}
