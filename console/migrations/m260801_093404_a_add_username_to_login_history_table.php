<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * The login_history table (from the Authentication module) only recorded phone-based
 * storefront logins. Admin Panel work needs the same table to also record backend
 * username+password logins, so it gets a nullable `username` column alongside `phone`.
 */
class m260801_093404_a_add_username_to_login_history_table extends Migration
{
    public function safeUp(): void
    {
        $this->addColumn('{{%login_history}}', 'username', $this->string()->null()->after('phone'));
    }

    public function safeDown(): void
    {
        $this->dropColumn('{{%login_history}}', 'username');
    }
}
