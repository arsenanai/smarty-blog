<?php
require_once __DIR__ . '/../vendor/autoload.php';

$pdo = new PDO(
    'mysql:host=db;dbname=smarty_blog;charset=utf8mb4',
    'blog_user',
    'blog_pass',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
);

$smarty = new Smarty();
$smarty->setTemplateDir(__DIR__ . '/../templates');
$smarty->setCompileDir(__DIR__ . '/../templates_c');
$smarty->setCacheDir(__DIR__ . '/../cache');

$categories = $pdo->query("SELECT name, slug FROM categories WHERE articles_count > 0 ORDER BY name")->fetchAll();
$smarty->assign('categories', $categories);

if (getenv('APP_ENV') === 'local') {
    $smarty->setCaching(Smarty::CACHING_OFF);
    $smarty->setCompileCheck(true);
} else {
    $smarty->setCaching(Smarty::CACHING_LIFETIME_CURRENT);
    $smarty->setCacheLifetime(3600);
    $smarty->setCompileCheck(false);
}

$manifestPath = __DIR__ . '/../public/build/.vite/manifest.json';
$jsFile = '';
$cssFile = '';

if (file_exists($manifestPath)) {
    $manifest = json_decode(file_get_contents($manifestPath), true);
    if (isset($manifest['js/main.js'])) {
        $jsFile = $manifest['js/main.js']['file'];
        if (isset($manifest['js/main.js']['css'][0])) {
            $cssFile = $manifest['js/main.js']['css'][0];
        }
    }
}
$smarty->assign('js_file', $jsFile);
$smarty->assign('css_file', $cssFile);

function format_views($views) {
    if ($views >= 1000000) {
        return round($views / 1000000, 1) . 'M';
    }
    if ($views >= 1000) {
        return round($views / 1000, 1) . 'k';
    }
    return $views;
}
$smarty->registerPlugin('modifier', 'format_views', 'format_views');
