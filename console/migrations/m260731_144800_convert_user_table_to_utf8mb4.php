<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * The template's initial migration created `user` with utf8/utf8_unicode_ci; the project
 * standard is UTF8MB4 (see Database Design Principles), so every other table is created with it.
 */
class m260731_144800_convert_user_table_to_utf8mb4 extends Migration
{
    public function safeUp(): void
    {
        if ($this->db->driverName !== 'mysql') {
            return;
        }

        $this->execute('ALTER TABLE {{%user}} CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    }

    public function safeDown(): void
    {
        if ($this->db->driverName !== 'mysql') {
            return;
        }

        $this->execute('ALTER TABLE {{%user}} CONVERT TO CHARACTER SET utf8 COLLATE utf8_unicode_ci');
    }
}
