<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Container\Container;

final class ArticleController extends Controller
{
    public function show(string $slug): void
    {
        $articleRepo = Container::getArticleRepository();
        $categoryRepo = Container::getCategoryRepository();

        $article = $articleRepo->findBySlug($slug);

        if (!$article) {
            http_response_code(404);
            $this->view->render('404.tpl');
            return;
        }

        $articleRepo->incrementViews((int)$article['id']);

        $categories = $categoryRepo->findByArticleId((int)$article['id']);
        $similarArticles = $articleRepo->getSimilarByArticleId((int)$article['id'], 3);

        $this->view->render('article.tpl', [
            'article' => $article,
            'categories' => $categories,
            'similarArticles' => $similarArticles,
        ]);
    }
}