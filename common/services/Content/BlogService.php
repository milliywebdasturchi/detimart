<?php

declare(strict_types=1);

namespace common\services\Content;

use common\helpers\SlugHelper;
use common\models\BlogPost;
use common\repositories\BlogPostRepository;
use common\services\Service;

final class BlogService extends Service
{
    public function __construct(
        private readonly BlogPostRepository $blogPostRepository,
        $config = [],
    ) {
        parent::__construct($config);
    }

    public function save(BlogPost $post, ?int $actorId): bool
    {
        $this->ensureSlug($post);

        if ($post->isNewRecord) {
            $post->created_by = $actorId;
        }

        return $this->blogPostRepository->save($post);
    }

    public function delete(BlogPost $post): void
    {
        $this->blogPostRepository->delete($post);
    }

    private function ensureSlug(BlogPost $post): void
    {
        if (trim((string) $post->slug) !== '') {
            return;
        }

        $base = SlugHelper::generate((string) $post->title);
        $slug = $base;
        $suffix = 2;

        while ($this->blogPostRepository->isSlugTaken($slug, $post->isNewRecord ? null : (int) $post->id)) {
            $slug = $base . '-' . $suffix;
            $suffix++;
        }

        $post->slug = $slug;
    }
}
