<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Repositories\CategoryRepositoryInterface;
use App\Repositories\ArticleRepositoryInterface;

final class CategoryController
{
    public function __construct(
        private readonly View $view,
        private readonly CategoryRepositoryInterface $categoryRepo,
        private readonly ArticleRepositoryInterface $articleRepo
    ) {}

    public function show(string $slug): void
    {
        $category = $this->categoryRepo->findBySlug($slug);

        if (!$category) {
            http_response_code(404);
            $this->view->render('404.tpl');
            return;
        }

        $sort      = $_GET['sort'] ?? 'date';
        $sortCol   = $sort === 'views' ? 'views' : 'created_at';
        $page      = max(1, (int)($_GET['page'] ?? 1));
        $perPage   = 6;
        $offset    = ($page - 1) * $perPage;
        $total     = (int)$category['articles_count'];
        $totalPages = (int)ceil($total / $perPage);

        $articles = $this->articleRepo->getPaginatedByCategory((int)$category['id'], $sortCol, $offset, $perPage);

        $this->view->render('category.tpl', [
            'category'   => $category,
            'articles'   => $articles,
            'page'       => $page,
            'totalPages' => $totalPages,
            'sort'       => $sort,
            'startPage'  => max(1, $page - 4),
            'endPage'    => min($totalPages, $page + 4),
        ]);
    }
}