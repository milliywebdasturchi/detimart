<?php

declare(strict_types=1);

use yii\db\Migration;

class m260801_102947_c_add_promo_columns_to_order_table extends Migration
{
    public function safeUp(): void
    {
        $this->addColumn('{{%order}}', 'promo_code', $this->string(50)->null()->after('payment_method'));
        $this->addColumn('{{%order}}', 'discount_amount', $this->decimal(12, 2)->notNull()->defaultValue(0)->after('delivery_fee'));
    }

    public function safeDown(): void
    {
        $this->dropColumn('{{%order}}', 'discount_amount');
        $this->dropColumn('{{%order}}', 'promo_code');
    }
}
