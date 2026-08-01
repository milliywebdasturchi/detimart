<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string|null $phone
 * @property string|null $username
 * @property string $ip
 * @property string|null $user_agent
 * @property bool $is_success
 * @property int $created_at
 *
 * @property-read User|null $user
 */
class LoginHistory extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%login_history}}';
    }

    public function getUser(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}
