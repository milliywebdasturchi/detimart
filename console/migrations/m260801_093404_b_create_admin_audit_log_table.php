<?php

declare(strict_types=1);

use yii\db\Migration;

class m260801_093404_b_create_admin_audit_log_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%admin_audit_log}}', [
            'id' => $this->primaryKey(),
            'actor_id' => $this->integer()->null(),
            'action' => $this->string(100)->notNull(),
            'target_type' => $this->string(100)->notNull(),
            'target_id' => $this->integer()->null(),
            'description' => $this->text()->notNull(),
            'created_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-admin_audit_log-actor_id', '{{%admin_audit_log}}', 'actor_id');
        $this->createIndex('idx-admin_audit_log-target_type-target_id', '{{%admin_audit_log}}', ['target_type', 'target_id']);

        $this->addForeignKey(
            'fk-admin_audit_log-actor_id',
            '{{%admin_audit_log}}',
            'actor_id',
            '{{%user}}',
            'id',
            'SET NULL',
            'CASCADE',
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-admin_audit_log-actor_id', '{{%admin_audit_log}}');
        $this->dropTable('{{%admin_audit_log}}');
    }
}
