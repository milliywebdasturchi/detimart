<?php

declare(strict_types=1);

use yii\db\Migration;

class m260801_110343_create_review_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%review}}', [
            'id' => $this->primaryKey(),
            'product_id' => $this->integer()->notNull(),
            'user_id' => $this->integer()->notNull(),
            'order_id' => $this->integer()->null(),
            'rating' => $this->smallInteger()->notNull(),
            'comment' => $this->text()->notNull(),
            'status' => $this->smallInteger()->notNull()->defaultValue(0),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-review-product_id-user_id', '{{%review}}', ['product_id', 'user_id'], true);
        $this->createIndex('idx-review-status', '{{%review}}', 'status');

        $this->addForeignKey(
            'fk-review-product_id',
            '{{%review}}',
            'product_id',
            '{{%product}}',
            'id',
            'CASCADE',
            'CASCADE',
        );
        $this->addForeignKey(
            'fk-review-user_id',
            '{{%review}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE',
            'CASCADE',
        );
        $this->addForeignKey(
            'fk-review-order_id',
            '{{%review}}',
            'order_id',
            '{{%order}}',
            'id',
            'SET NULL',
            'CASCADE',
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-review-order_id', '{{%review}}');
        $this->dropForeignKey('fk-review-user_id', '{{%review}}');
        $this->dropForeignKey('fk-review-product_id', '{{%review}}');
        $this->dropTable('{{%review}}');
    }
}
