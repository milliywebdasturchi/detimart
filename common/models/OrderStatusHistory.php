<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $order_id
 * @property int $status
 * @property string|null $comment
 * @property int|null $created_by
 * @property int $created_at
 *
 * @property-read User|null $author
 */
class OrderStatusHistory extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%order_status_history}}';
    }

    public function rules(): array
    {
        return [
            [['order_id', 'status'], 'required'],
            [['order_id', 'status', 'created_by'], 'integer'],
            ['status', 'in', 'range' => Order::statusList()],
            ['comment', 'string', 'max' => 512],
        ];
    }

    public function beforeSave($insert): bool
    {
        if ($insert) {
            $this->created_at = time();
        }

        return parent::beforeSave($insert);
    }

    public function getAuthor(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }
}
