<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Container\Container;

abstract class Controller
{
    public function __construct(protected View $view)
    {
        try {
            $categories = Container::getCategoryRepository()->findAll();
        } catch (\Throwable) {
            $categories = [];
        }
        $this->view->assign('categories', $categories);
    }
}