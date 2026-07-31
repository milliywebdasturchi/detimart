<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * Seeds the base RBAC role hierarchy.
 *
 * customer          — storefront user (default role assigned on registration)
 * manager           — backend, limited to operational modules (orders, warehouse)
 * admin             — backend, full access, inherits manager
 * superadmin        — full system access, inherits admin
 */
class m260731_144618_rbac_init_roles extends Migration
{
    public function safeUp(): void
    {
        $auth = Yii::$app->authManager;

        $customer = $auth->createRole('customer');
        $auth->add($customer);

        $accessBackend = $auth->createPermission('accessBackend');
        $accessBackend->description = 'Access the admin backend application';
        $auth->add($accessBackend);

        $manager = $auth->createRole('manager');
        $auth->add($manager);
        $auth->addChild($manager, $accessBackend);

        $admin = $auth->createRole('admin');
        $auth->add($admin);
        $auth->addChild($admin, $manager);

        $superadmin = $auth->createRole('superadmin');
        $auth->add($superadmin);
        $auth->addChild($superadmin, $admin);
    }

    public function safeDown(): void
    {
        $auth = Yii::$app->authManager;

        foreach (['superadmin', 'admin', 'manager', 'customer'] as $role) {
            $auth->remove($auth->getRole($role));
        }

        $auth->remove($auth->getPermission('accessBackend'));
    }
}
