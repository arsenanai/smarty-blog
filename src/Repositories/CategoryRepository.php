<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

readonly class CategoryRepository implements CategoryRepositoryInterface
{
    public function __construct(private PDO $pdo) {}

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM categories WHERE slug = :slug");
        $stmt->bindValue(':slug', $slug, PDO::PARAM_STR);
        $stmt->execute();

        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function findByArticleId(int $articleId): array
    {
        $stmt = $this->pdo->prepare("
            SELECT c.* FROM categories c
            JOIN article_category ac ON c.id = ac.category_id
            WHERE ac.article_id = :articleId
        ");
        $stmt->bindValue(':articleId', $articleId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function findAll(): array
    {
        return $this->pdo
            ->query("SELECT id, name, slug FROM categories ORDER BY name")
            ->fetchAll();
    }
}