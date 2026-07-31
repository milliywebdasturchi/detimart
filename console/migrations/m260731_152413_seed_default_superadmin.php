<?php

declare(strict_types=1);

use yii\db\Migration;
use yii\db\Query;

/**
 * Creates the first backend account so the admin panel has someone able to log in.
 * The generated password is printed once to the console output — change it after first login.
 */
class m260731_152413_seed_default_superadmin extends Migration
{
    public function safeUp(): void
    {
        $password = Yii::$app->security->generateRandomString(12);

        $this->insert('{{%user}}', [
            'username' => 'admin',
            'email' => 'admin@detimart.uz',
            'auth_key' => Yii::$app->security->generateRandomString(),
            'password_hash' => Yii::$app->security->generatePasswordHash($password),
            'status' => 10,
            'created_at' => time(),
            'updated_at' => time(),
        ]);

        $userId = (int) $this->db->getLastInsertID();

        $auth = Yii::$app->authManager;
        $auth->assign($auth->getRole('superadmin'), $userId);

        echo "    > default superadmin created — username: admin  password: {$password}\n";
        echo "    > IMPORTANT: log in and change this password immediately.\n";
    }

    public function safeDown(): void
    {
        $user = (new Query())->select('id')->from('{{%user}}')->where(['username' => 'admin'])->one($this->db);

        if ($user === false) {
            return;
        }

        Yii::$app->authManager->revokeAll((int) $user['id']);
        $this->delete('{{%user}}', ['id' => $user['id']]);
    }
}
