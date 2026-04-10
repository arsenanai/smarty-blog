<?php

declare(strict_types=1);

namespace App\Core;

use Smarty\Smarty;

readonly class View
{
    private Smarty $smarty;

    public function __construct()
    {
        $this->smarty = new Smarty();

        $baseDir = dirname(__DIR__, 2);
        $this->smarty->setTemplateDir($baseDir . '/templates');
        $this->smarty->setCompileDir($baseDir . '/templates_c');
        $this->smarty->setCacheDir($baseDir . '/cache');
        $this->smarty->setEscapeHtml(true);

        $this->registerPlugins();
        $this->assignGlobalVariables($baseDir);
    }

    public function assign(string $key, mixed $value): void
    {
        $this->smarty->assign($key, $value);
    }

    private function registerPlugins(): void
    {
        $this->smarty->registerPlugin('modifier', 'format_views', function($views) {
            return \App\Helpers\NumberFormatter::formatViews($views);
        });
    }

    public function render(string $template, array $data = []): void
    {
        foreach ($data as $key => $value) {
            $this->smarty->assign($key, $value);
        }
        $this->smarty->display($template);
    }

    private function assignGlobalVariables(string $baseDir): void
    {
        $manifestPath = $baseDir . '/public/build/.vite/manifest.json';
        $jsFile = $cssFile = '';

        if (file_exists($manifestPath)) {
            $manifest = json_decode(file_get_contents($manifestPath), true);
            $jsFile = $manifest['js/main.js']['file'] ?? '';
            $cssFile = $manifest['js/main.js']['css'][0] ?? '';
        }

        $this->smarty->assign('js_file', $jsFile);
        $this->smarty->assign('css_file', $cssFile);
        $this->smarty->assign('categories', []);
    }
}