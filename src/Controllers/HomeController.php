<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Repositories\ArticleRepositoryInterface;

final class HomeController
{
    public function __construct(
        private readonly View $view,
        private readonly ArticleRepositoryInterface $articleRepo
    ) {}

    public function index(): void
    {
        $homeData = $this->articleRepo->getHomePageData();
        $this->view->render('home.tpl', ['homeData' => $homeData]);
    }
}