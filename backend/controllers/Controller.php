<?php

declare(strict_types=1);

namespace backend\controllers;

use yii\filters\AccessControl;
use yii\web\Controller as BaseController;

/**
 * Base controller for the backend application: every action requires the `accessBackend`
 * RBAC permission by default. Controllers with public actions (e.g. the login page) override
 * {@see behaviors()} to allow them explicitly.
 */
abstract class Controller extends BaseController
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['accessBackend'],
                    ],
                ],
            ],
        ];
    }
}
