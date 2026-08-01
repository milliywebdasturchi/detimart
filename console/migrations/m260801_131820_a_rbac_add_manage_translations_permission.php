<?php

declare(strict_types=1);

use yii\db\Migration;

class m260801_131820_a_rbac_add_manage_translations_permission extends Migration
{
    public function safeUp(): void
    {
        $auth = Yii::$app->authManager;

        $permission = $auth->createPermission('manageTranslations');
        $auth->add($permission);
        $auth->addChild($auth->getRole('admin'), $permission);
    }

    public function safeDown(): void
    {
        $auth = Yii::$app->authManager;
        $permission = $auth->getPermission('manageTranslations');

        if ($permission !== null) {
            $auth->remove($permission);
        }
    }
}
