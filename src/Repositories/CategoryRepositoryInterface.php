<?php

declare(strict_types=1);

namespace App\Repositories;

interface CategoryRepositoryInterface
{
    public function findBySlug(string $slug): ?array;
    public function findByArticleId(int $articleId): array;
    public function findAll(): array;
}