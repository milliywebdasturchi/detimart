<?php

declare(strict_types=1);

namespace common\services\Marketing;

use common\models\Banner;
use common\repositories\BannerRepository;
use common\services\Service;

final class BannerService extends Service
{
    public function __construct(
        private readonly BannerRepository $bannerRepository,
        $config = [],
    ) {
        parent::__construct($config);
    }

    public function save(Banner $banner): bool
    {
        return $this->bannerRepository->save($banner);
    }

    public function delete(Banner $banner): void
    {
        $this->bannerRepository->delete($banner);
    }
}
