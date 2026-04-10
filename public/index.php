<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use App\Core\Database;
use App\Core\View;
use App\Core\Router;
use App\Repositories\ArticleRepository;
use App\Repositories\CategoryRepository;
use App\Controllers\HomeController;
use App\Controllers\CategoryController;
use App\Controllers\ArticleController;

$db          = (new Database())->getConnection();
$view        = new View();
$categoryRepo = new CategoryRepository($db);
$articleRepo  = new ArticleRepository($db);

try {
    $view->assign('categories', $categoryRepo->findAll());
} catch (\Throwable) {
    $view->assign('categories', []);
}

$router = new Router($view);

$router->add('/', [new HomeController($view, $articleRepo), 'index']);
$router->add('/category/([\w-]+)', [new CategoryController($view, $categoryRepo, $articleRepo), 'show']);
$router->add('/article/([\w-]+)', [new ArticleController($view, $articleRepo, $categoryRepo), 'show']);

try {
    $router->dispatch($_SERVER['REQUEST_URI']);
} catch (\RuntimeException $e) {
    http_response_code(500);
    $view->render('500.tpl');
} catch (\Exception $e) {
    http_response_code(404);
    $view->render('404.tpl');
}