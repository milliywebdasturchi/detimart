<?php

declare(strict_types=1);

use yii\db\Migration;

class m260801_010845_c_create_compare_item_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%compare_item}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'product_id' => $this->integer()->notNull(),
            'created_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-compare_item-user_id-product_id', '{{%compare_item}}', ['user_id', 'product_id'], true);

        $this->addForeignKey(
            'fk-compare_item-user_id',
            '{{%compare_item}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE',
            'CASCADE',
        );
        $this->addForeignKey(
            'fk-compare_item-product_id',
            '{{%compare_item}}',
            'product_id',
            '{{%product}}',
            'id',
            'CASCADE',
            'CASCADE',
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-compare_item-product_id', '{{%compare_item}}');
        $this->dropForeignKey('fk-compare_item-user_id', '{{%compare_item}}');
        $this->dropTable('{{%compare_item}}');
    }
}
