<?php

declare(strict_types=1);

namespace App\Repositories;

interface ArticleRepositoryInterface
{
    public function getPaginatedByCategory(int $categoryId, string $sortCol, int $offset, int $perPage): array;
    public function incrementViews(int $articleId): void;
    public function findBySlug(string $slug): ?array;
    public function getSimilarByArticleId(int $articleId, int $limit = 3): array;
    public function getHomePageData(): array;
}