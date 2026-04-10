<?php

declare(strict_types=1);

namespace App\Helpers;

final class NumberFormatter
{
    public static function formatViews(int|float $views): string
    {
        if ($views >= 1_000_000) {
            return round($views / 1_000_000, 1) . 'M';
        }
        if ($views >= 1_000) {
            return round($views / 1_000, 1) . 'k';
        }
        return (string)(int)$views;
    }
}