<?php

declare(strict_types=1);

namespace backend\controllers;

use yii\filters\AccessControl;
use yii\web\Controller as BaseController;

/**
 * Base controller for the backend application: every action requires an RBAC permission —
 * `accessBackend` by default, or a more specific module permission returned by
 * {@see requiredPermission()} for controllers that manage a restricted module (only admin+ can
 * manage the catalog, only superadmin can manage users, etc). Controllers with public actions
 * (e.g. the login page) override {@see behaviors()} to allow them explicitly.
 */
abstract class Controller extends BaseController
{
    protected function requiredPermission(): string
    {
        return 'accessBackend';
    }

    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => [$this->requiredPermission()],
                    ],
                ],
            ],
        ];
    }
}
