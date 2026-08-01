<?php

declare(strict_types=1);

use yii\db\Migration;

class m260801_102947_a_create_promo_code_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%promo_code}}', [
            'id' => $this->primaryKey(),
            'code' => $this->string(50)->notNull(),
            'discount_type' => $this->string(10)->notNull(),
            'discount_value' => $this->decimal(12, 2)->notNull(),
            'min_order_amount' => $this->decimal(12, 2)->notNull()->defaultValue(0),
            'usage_limit' => $this->integer()->null(),
            'used_count' => $this->integer()->notNull()->defaultValue(0),
            'valid_from' => $this->integer()->null(),
            'valid_until' => $this->integer()->null(),
            'status' => $this->smallInteger()->notNull()->defaultValue(10),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-promo_code-code', '{{%promo_code}}', 'code', true);
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%promo_code}}');
    }
}
