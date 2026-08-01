<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * Splits the single `accessBackend` gate into per-module permissions so roles map to what the
 * skill's role comments always intended:
 *
 * manager    — accessBackend, manageOrders, manageWarehouse
 * admin      — manager + manageCatalog, manageBanners, managePromoCodes, manageReports
 * superadmin — admin + manageUsers
 */
class m260801_093404_rbac_add_module_permissions extends Migration
{
    private const MANAGER_PERMISSIONS = ['manageOrders', 'manageWarehouse'];

    private const ADMIN_PERMISSIONS = ['manageCatalog', 'manageBanners', 'managePromoCodes', 'manageReports'];

    private const SUPERADMIN_PERMISSIONS = ['manageUsers'];

    public function safeUp(): void
    {
        $auth = Yii::$app->authManager;

        $manager = $auth->getRole('manager');
        foreach (self::MANAGER_PERMISSIONS as $name) {
            $permission = $auth->createPermission($name);
            $auth->add($permission);
            $auth->addChild($manager, $permission);
        }

        $admin = $auth->getRole('admin');
        foreach (self::ADMIN_PERMISSIONS as $name) {
            $permission = $auth->createPermission($name);
            $auth->add($permission);
            $auth->addChild($admin, $permission);
        }

        $superadmin = $auth->getRole('superadmin');
        foreach (self::SUPERADMIN_PERMISSIONS as $name) {
            $permission = $auth->createPermission($name);
            $auth->add($permission);
            $auth->addChild($superadmin, $permission);
        }
    }

    public function safeDown(): void
    {
        $auth = Yii::$app->authManager;

        foreach ([...self::MANAGER_PERMISSIONS, ...self::ADMIN_PERMISSIONS, ...self::SUPERADMIN_PERMISSIONS] as $name) {
            $permission = $auth->getPermission($name);

            if ($permission !== null) {
                $auth->remove($permission);
            }
        }
    }
}
