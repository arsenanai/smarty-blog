<?php

declare(strict_types=1);

namespace App\Container;

use App\Core\Database;
use App\Core\View;
use App\Repositories\ArticleRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\ArticleRepositoryInterface;
use App\Repositories\CategoryRepositoryInterface;

final class Container
{
    private static array $instances = [];

    public static function getDatabase(): Database
    {
        return self::get(Database::class);
    }

    public static function getView(): View
    {
        return self::get(View::class);
    }

    public static function getArticleRepository(): ArticleRepositoryInterface
    {
        return self::get(ArticleRepository::class);
    }

    public static function getCategoryRepository(): CategoryRepositoryInterface
    {
        return self::get(CategoryRepository::class);
    }

    private static function get(string $class): object
    {
        if (!isset(self::$instances[$class])) {
            self::$instances[$class] = self::create($class);
        }
        return self::$instances[$class];
    }

    private static function create(string $class): object
    {
        return match ($class) {
            \App\Core\Database::class => new \App\Core\Database(),
            \App\Core\View::class => new \App\Core\View(),
            \App\Repositories\ArticleRepository::class => new \App\Repositories\ArticleRepository(self::getDatabase()->getConnection()),
            \App\Repositories\CategoryRepository::class => new \App\Repositories\CategoryRepository(self::getDatabase()->getConnection()),
            default => throw new \RuntimeException("Unknown class: $class"),
        };
    }
}