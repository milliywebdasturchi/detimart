<?php

declare(strict_types=1);

namespace common\repositories;

use common\models\PromoCode;

/**
 * @method PromoCode|null findById(int $id)
 */
final class PromoCodeRepository extends Repository
{
    protected function modelClass(): string
    {
        return PromoCode::class;
    }

    public function findByCode(string $code): ?PromoCode
    {
        return PromoCode::findOne(['code' => mb_strtoupper(trim($code))]);
    }

    /**
     * @return PromoCode[]
     */
    public function findAllOrdered(): array
    {
        return PromoCode::find()->orderBy(['id' => SORT_DESC])->all();
    }

    public function isCodeTaken(string $code, ?int $excludeId = null): bool
    {
        $query = PromoCode::find()->where(['code' => mb_strtoupper(trim($code))]);

        if ($excludeId !== null) {
            $query->andWhere(['<>', 'id', $excludeId]);
        }

        return $query->exists();
    }
}
