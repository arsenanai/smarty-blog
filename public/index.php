<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use App\Core\View;
use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\CategoryController;
use App\Controllers\ArticleController;

$view = new View();
$router = new Router($view);

$router->add('/', [new HomeController($view), 'index']);
$router->add('/category/([\w-]+)', [new CategoryController($view), 'show']);
$router->add('/article/([\w-]+)', [new ArticleController($view), 'show']);

try {
    $router->dispatch($_SERVER['REQUEST_URI']);
} catch (\RuntimeException $e) {
    http_response_code(500);
    $view->render('500.tpl');
} catch (\Exception $e) {
    http_response_code(404);
    $view->render('404.tpl');
}