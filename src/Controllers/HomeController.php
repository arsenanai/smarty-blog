<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Container\Container;

final class HomeController extends Controller
{
    public function index(): void
    {
        $articleRepo = Container::getArticleRepository();
        $homeData = $articleRepo->getHomePageData();
        
        $this->view->render('home.tpl', [
            'homeData' => $homeData,
        ]);
    }
}