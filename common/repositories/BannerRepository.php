<?php

declare(strict_types=1);

namespace common\repositories;

use common\models\Banner;

/**
 * @method Banner|null findById(int $id)
 */
final class BannerRepository extends Repository
{
    protected function modelClass(): string
    {
        return Banner::class;
    }

    /**
     * @return Banner[]
     */
    public function findAllOrdered(): array
    {
        return Banner::find()->orderBy(['sort_order' => SORT_ASC, 'id' => SORT_DESC])->all();
    }

    /**
     * @return Banner[]
     */
    public function findActiveByPosition(string $position): array
    {
        $candidates = Banner::find()
            ->where(['position' => $position, 'status' => Banner::STATUS_ACTIVE])
            ->orderBy(['sort_order' => SORT_ASC, 'id' => SORT_DESC])
            ->all();

        return array_values(array_filter($candidates, static fn (Banner $banner): bool => $banner->isCurrentlyActive()));
    }
}
