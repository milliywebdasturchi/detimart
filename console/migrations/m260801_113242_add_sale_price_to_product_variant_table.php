<?php

declare(strict_types=1);

use yii\db\Migration;

class m260801_113242_add_sale_price_to_product_variant_table extends Migration
{
    public function safeUp(): void
    {
        $this->addColumn('{{%product_variant}}', 'sale_price', $this->decimal(12, 2)->null()->after('price'));
        $this->addColumn('{{%product_variant}}', 'sale_starts_at', $this->integer()->null()->after('sale_price'));
        $this->addColumn('{{%product_variant}}', 'sale_ends_at', $this->integer()->null()->after('sale_starts_at'));
    }

    public function safeDown(): void
    {
        $this->dropColumn('{{%product_variant}}', 'sale_ends_at');
        $this->dropColumn('{{%product_variant}}', 'sale_starts_at');
        $this->dropColumn('{{%product_variant}}', 'sale_price');
    }
}
