<?php

declare(strict_types=1);

use yii\db\Migration;

class m260731_144618_add_phone_and_telegram_to_user_table extends Migration
{
    public function safeUp(): void
    {
        $this->alterColumn('{{%user}}', 'username', $this->string()->null());
        $this->alterColumn('{{%user}}', 'email', $this->string()->null());
        $this->alterColumn('{{%user}}', 'password_hash', $this->string()->null());

        $this->addColumn('{{%user}}', 'phone', $this->string(20)->null()->after('id'));
        $this->addColumn('{{%user}}', 'phone_verified_at', $this->integer()->null());
        $this->addColumn('{{%user}}', 'telegram_id', $this->bigInteger()->null());

        $this->createIndex('idx-user-phone', '{{%user}}', 'phone', true);
        $this->createIndex('idx-user-telegram_id', '{{%user}}', 'telegram_id', true);
    }

    public function safeDown(): void
    {
        $this->dropIndex('idx-user-telegram_id', '{{%user}}');
        $this->dropIndex('idx-user-phone', '{{%user}}');

        $this->dropColumn('{{%user}}', 'telegram_id');
        $this->dropColumn('{{%user}}', 'phone_verified_at');
        $this->dropColumn('{{%user}}', 'phone');

        $this->alterColumn('{{%user}}', 'password_hash', $this->string()->notNull());
        $this->alterColumn('{{%user}}', 'email', $this->string()->notNull());
        $this->alterColumn('{{%user}}', 'username', $this->string()->notNull());
    }
}
