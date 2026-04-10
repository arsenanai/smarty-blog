<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

readonly class ArticleRepository implements ArticleRepositoryInterface
{
    public function __construct(private PDO $pdo) {}

    public function getPaginatedByCategory(int $categoryId, string $sortCol, int $offset, int $perPage): array
    {
        $allowedSorts = ['created_at', 'views'];
        $sortCol = in_array($sortCol, $allowedSorts, true) ? $sortCol : 'created_at';

        $sql = "
            SELECT a.*
            FROM articles a
            JOIN (
                SELECT article_id
                FROM article_category
                WHERE category_id = :categoryId
                ORDER BY {$sortCol} DESC
                LIMIT :perPage OFFSET :offset
            ) sub ON a.id = sub.article_id
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':categoryId', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':perPage',    $perPage,    PDO::PARAM_INT);
        $stmt->bindValue(':offset',     $offset,     PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function incrementViews(int $articleId): void
    {
        $this->pdo->beginTransaction();
        try {
            $this->pdo
                ->prepare("UPDATE articles SET views = views + 1 WHERE id = :id")
                ->execute([':id' => $articleId]);
            $this->pdo
                ->prepare("UPDATE article_category SET views = views + 1 WHERE article_id = :id")
                ->execute([':id' => $articleId]);
            $this->pdo->commit();
        } catch (\Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM articles WHERE slug = :slug");
        $stmt->bindValue(':slug', $slug, PDO::PARAM_STR);
        $stmt->execute();

        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function getSimilarByArticleId(int $articleId, int $limit = 3): array
    {
        $stmt = $this->pdo->prepare("
            SELECT a.id, a.title, a.slug, a.image, a.description, a.views, a.created_at
            FROM article_category ac
            JOIN articles a ON a.id = ac.article_id
            WHERE ac.category_id = (
                SELECT category_id FROM article_category WHERE article_id = :articleId LIMIT 1
            ) AND ac.article_id != :excludeId
            ORDER BY ac.created_at DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':articleId', $articleId, PDO::PARAM_INT);
        $stmt->bindValue(':excludeId', $articleId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getHomePageData(): array
    {
        $categories = $this->pdo->query("SELECT id, name, slug, description FROM categories ORDER BY name ASC")->fetchAll();

        $articleStmt = $this->pdo->prepare("
            SELECT a.id, a.title, a.slug, a.image, a.description, a.created_at, a.views
            FROM article_category ac
            JOIN articles a ON a.id = ac.article_id
            WHERE ac.category_id = :categoryId
            ORDER BY ac.created_at DESC
            LIMIT 3
        ");

        $sections = [];
        foreach ($categories as $cat) {
            $articleStmt->execute([':categoryId' => $cat['id']]);
            $sections[] = [
                'category' => $cat,
                'articles' => $articleStmt->fetchAll(),
            ];
        }

        return $sections;
    }
}