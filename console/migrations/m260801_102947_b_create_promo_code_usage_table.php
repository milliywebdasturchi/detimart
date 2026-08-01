<?php

declare(strict_types=1);

use yii\db\Migration;

class m260801_102947_b_create_promo_code_usage_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%promo_code_usage}}', [
            'id' => $this->primaryKey(),
            'promo_code_id' => $this->integer()->notNull(),
            'order_id' => $this->integer()->notNull(),
            'user_id' => $this->integer()->notNull(),
            'discount_amount' => $this->decimal(12, 2)->notNull(),
            'created_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-promo_code_usage-promo_code_id', '{{%promo_code_usage}}', 'promo_code_id');
        $this->createIndex('idx-promo_code_usage-user_id', '{{%promo_code_usage}}', 'user_id');

        $this->addForeignKey(
            'fk-promo_code_usage-promo_code_id',
            '{{%promo_code_usage}}',
            'promo_code_id',
            '{{%promo_code}}',
            'id',
            'CASCADE',
            'CASCADE',
        );
        $this->addForeignKey(
            'fk-promo_code_usage-order_id',
            '{{%promo_code_usage}}',
            'order_id',
            '{{%order}}',
            'id',
            'CASCADE',
            'CASCADE',
        );
        $this->addForeignKey(
            'fk-promo_code_usage-user_id',
            '{{%promo_code_usage}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE',
            'CASCADE',
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-promo_code_usage-user_id', '{{%promo_code_usage}}');
        $this->dropForeignKey('fk-promo_code_usage-order_id', '{{%promo_code_usage}}');
        $this->dropForeignKey('fk-promo_code_usage-promo_code_id', '{{%promo_code_usage}}');
        $this->dropTable('{{%promo_code_usage}}');
    }
}
