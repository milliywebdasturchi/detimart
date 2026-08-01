<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * Immutable record of a sensitive admin action (role change, user status change, etc).
 *
 * @property int $id
 * @property int|null $actor_id
 * @property string $action
 * @property string $target_type
 * @property int|null $target_id
 * @property string $description
 * @property int $created_at
 *
 * @property-read User|null $actor
 */
class AdminAuditLog extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%admin_audit_log}}';
    }

    public function rules(): array
    {
        return [
            [['action', 'target_type', 'description'], 'required'],
            [['actor_id', 'target_id'], 'integer'],
            ['action', 'string', 'max' => 100],
            ['target_type', 'string', 'max' => 100],
            ['description', 'string'],
        ];
    }

    public function getActor(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'actor_id']);
    }
}
