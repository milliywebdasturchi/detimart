<?php

declare(strict_types=1);

use yii\db\Migration;

class m260801_110734_b_rbac_add_manage_blog_permission extends Migration
{
    public function safeUp(): void
    {
        $auth = Yii::$app->authManager;

        $permission = $auth->createPermission('manageBlog');
        $auth->add($permission);
        $auth->addChild($auth->getRole('admin'), $permission);
    }

    public function safeDown(): void
    {
        $auth = Yii::$app->authManager;
        $permission = $auth->getPermission('manageBlog');

        if ($permission !== null) {
            $auth->remove($permission);
        }
    }
}
