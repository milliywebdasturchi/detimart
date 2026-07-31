<?php

declare(strict_types=1);

use yii\db\Migration;

class m260731_185342_a_create_customer_address_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%customer_address}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'title' => $this->string()->null(),
            'full_name' => $this->string()->notNull(),
            'phone' => $this->string(20)->notNull(),
            'region' => $this->string()->notNull(),
            'address_line' => $this->text()->notNull(),
            'is_default' => $this->boolean()->notNull()->defaultValue(false),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-customer_address-user_id', '{{%customer_address}}', 'user_id');

        $this->addForeignKey(
            'fk-customer_address-user_id',
            '{{%customer_address}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE',
            'CASCADE',
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-customer_address-user_id', '{{%customer_address}}');
        $this->dropTable('{{%customer_address}}');
    }
}
