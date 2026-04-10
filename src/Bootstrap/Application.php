<?php

declare(strict_types=1);

namespace App\Bootstrap;

final class Application
{
    public static function run(): void
    {
        self::defineConstants();
        self::loadEnv();
    }

    private static function defineConstants(): void
    {
        define('APP_ROOT', dirname(__DIR__, 2));
        define('APP_ENV', getenv('APP_ENV') ?: 'production');
    }

    private static function loadEnv(): void
    {
        $envFile = APP_ROOT . '/.env';
        if (file_exists($envFile)) {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (str_starts_with($line, '#')) {
                    continue;
                }
                if (str_contains($line, '=')) {
                    [$key, $value] = explode('=', $line, 2);
                    $_ENV[trim($key)] = trim($value);
                    putenv(trim($key) . '=' . trim($value));
                }
            }
        }
    }
}