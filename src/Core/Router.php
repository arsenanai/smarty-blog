<?php

declare(strict_types=1);

namespace App\Core;

use App\Core\View;
use InvalidArgumentException;

final class Router
{
    private array $routes = [];
    private View $view;

    public function __construct(View $view)
    {
        $this->view = $view;
    }

    public function add(string $pattern, callable $handler): self
    {
        $this->routes[$pattern] = $handler;
        return $this;
    }

    public function dispatch(string $uri): void
    {
        $uri = $this->normalizeUri($uri);

        foreach ($this->routes as $pattern => $handler) {
            if (preg_match("#^{$pattern}$#", $uri, $matches)) {
                array_shift($matches);
                $this->executeHandler($handler, $matches);
                return;
            }
        }

        http_response_code(404);
        $this->view->render('404.tpl');
    }

    private function normalizeUri(string $uri): string
    {
        $uri = parse_url($uri, PHP_URL_PATH);
        return rtrim($uri, '/') ?: '/';
    }

    private function executeHandler(callable $handler, array $params): void
    {
        $result = $handler(...$params);
        
        if ($result instanceof Response) {
            $result->send();
        }
    }
}

readonly class Response
{
    public function __construct(
        private string $content,
        private int $statusCode = 200,
        private array $headers = []
    ) {}

    public function send(): void
    {
        http_response_code($this->statusCode);
        
        foreach ($this->headers as $name => $value) {
            header("$name: $value");
        }
        
        echo $this->content;
    }
}