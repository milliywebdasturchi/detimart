<?php

declare(strict_types=1);

use yii\db\Migration;

class m260801_010845_a_add_full_name_to_user_table extends Migration
{
    public function safeUp(): void
    {
        $this->addColumn('{{%user}}', 'full_name', $this->string()->null()->after('phone'));
    }

    public function safeDown(): void
    {
        $this->dropColumn('{{%user}}', 'full_name');
    }
}
