<?php

declare(strict_types=1);

use common\helpers\SlugHelper;
use yii\db\Migration;

class m260731_162747_f_seed_default_attributes extends Migration
{
    private const ATTRIBUTES = [
        'Rang' => ['Qizil', 'Ko\'k', 'Yashil', 'Sariq', 'Oq', 'Qora', 'Pushti'],
        'O\'lcham' => ['80', '86', '92', '98', '104', '110', '116', '122', '128'],
        'Yosh' => ['0-3 oy', '3-6 oy', '6-12 oy', '1-2 yosh', '2-3 yosh', '3-5 yosh', '5-7 yosh', '7-10 yosh'],
        'Fasl' => ['Yozgi', 'Qishki', 'Bahor-kuz', 'Barcha fasllar'],
        'Material' => ['Paxta', 'Sintetika', 'Sharsti', 'Trikotaj', 'Denim'],
    ];

    public function safeUp(): void
    {
        $now = time();

        foreach (self::ATTRIBUTES as $name => $values) {
            $this->insert('{{%attribute}}', [
                'name' => $name,
                'slug' => SlugHelper::generate($name),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $attributeId = (int) $this->db->getLastInsertID();

            foreach ($values as $index => $value) {
                $this->insert('{{%attribute_value}}', [
                    'attribute_id' => $attributeId,
                    'value' => $value,
                    'slug' => SlugHelper::generate($value),
                    'sort_order' => $index,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function safeDown(): void
    {
        foreach (array_keys(self::ATTRIBUTES) as $name) {
            $this->delete('{{%attribute}}', ['name' => $name]);
        }
    }
}
