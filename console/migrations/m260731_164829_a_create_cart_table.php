<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * One cart per registered user (`user_id`) or per guest session (`session_id`) — each is
 * separately unique so at most one active cart exists per identity.
 */
class m260731_164829_a_create_cart_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%cart}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->null(),
            'session_id' => $this->string()->null(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-cart-user_id', '{{%cart}}', 'user_id', true);
        $this->createIndex('idx-cart-session_id', '{{%cart}}', 'session_id', true);

        $this->addForeignKey(
            'fk-cart-user_id',
            '{{%cart}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE',
            'CASCADE',
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-cart-user_id', '{{%cart}}');
        $this->dropTable('{{%cart}}');
    }
}
