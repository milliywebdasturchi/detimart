<?php

declare(strict_types=1);

namespace common\repositories;

use common\models\BlogPost;

/**
 * @method BlogPost|null findById(int $id)
 */
final class BlogPostRepository extends Repository
{
    protected function modelClass(): string
    {
        return BlogPost::class;
    }

    public function findBySlug(string $slug): ?BlogPost
    {
        return BlogPost::findOne(['slug' => $slug]);
    }

    /**
     * @return BlogPost[]
     */
    public function findPublished(int $limit, int $offset): array
    {
        return BlogPost::find()
            ->where(['status' => BlogPost::STATUS_PUBLISHED])
            ->andWhere(['or', ['published_at' => null], ['<=', 'published_at', time()]])
            ->orderBy(['published_at' => SORT_DESC, 'id' => SORT_DESC])
            ->limit($limit)
            ->offset($offset)
            ->all();
    }

    public function countPublished(): int
    {
        return (int) BlogPost::find()
            ->where(['status' => BlogPost::STATUS_PUBLISHED])
            ->andWhere(['or', ['published_at' => null], ['<=', 'published_at', time()]])
            ->count();
    }

    /**
     * @return BlogPost[]
     */
    public function findAllOrdered(): array
    {
        return BlogPost::find()->orderBy(['id' => SORT_DESC])->all();
    }

    public function isSlugTaken(string $slug, ?int $excludeId = null): bool
    {
        $query = BlogPost::find()->where(['slug' => $slug]);

        if ($excludeId !== null) {
            $query->andWhere(['<>', 'id', $excludeId]);
        }

        return $query->exists();
    }
}
