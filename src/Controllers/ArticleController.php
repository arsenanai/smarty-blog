<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Repositories\ArticleRepositoryInterface;
use App\Repositories\CategoryRepositoryInterface;

final class ArticleController
{
    public function __construct(
        private readonly View $view,
        private readonly ArticleRepositoryInterface $articleRepo,
        private readonly CategoryRepositoryInterface $categoryRepo
    ) {}

    public function show(string $slug): void
    {
        $article = $this->articleRepo->findBySlug($slug);

        if (!$article) {
            http_response_code(404);
            $this->view->render('404.tpl');
            return;
        }

        $this->articleRepo->incrementViews((int)$article['id']);

        $categories     = $this->categoryRepo->findByArticleId((int)$article['id']);
        $similarArticles = $this->articleRepo->getSimilarByArticleId((int)$article['id'], 3);

        $this->view->render('article.tpl', [
            'article'        => $article,
            'categories'     => $categories,
            'similarArticles' => $similarArticles,
        ]);
    }
}