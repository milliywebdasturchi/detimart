<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string|null $phone
 * @property string $ip
 * @property string|null $user_agent
 * @property bool $is_success
 * @property int $created_at
 */
class LoginHistory extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%login_history}}';
    }
}
