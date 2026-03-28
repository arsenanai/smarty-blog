<?php
$stmt = $pdo->prepare('SELECT * FROM categories WHERE slug = ?');
$stmt->execute([$slug]);
$category = $stmt->fetch();

if (!$category) {
    http_response_code(404);
    $smarty->display('404.tpl');
    exit;
}

$sort = 'date';
if (isset($_GET['sort']) && in_array($_GET['sort'], ['date', 'views']))
    $sort = $_GET['sort'];

$sortCol = $sort === 'views' ? 'views' : 'created_at';

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 6;
$offset = ($page - 1) * $perPage;

$total = $category['articles_count'];
$totalPages = ceil($total / $perPage);

$stmt = $pdo->prepare("
    SELECT a.* 
    FROM articles a
    JOIN (
        SELECT article_id, created_at
        FROM article_category
        WHERE category_id = ? 
        ORDER BY $sortCol DESC 
        LIMIT $perPage OFFSET $offset
    ) sub ON a.id = sub.article_id AND a.created_at = sub.created_at
");
$stmt->execute([$category['id']]);
$articles = $stmt->fetchAll();

$startPage = max(1, $page - 4);
$endPage = min($totalPages, $page + 4);

$smarty->assign([
    'category' => $category, 
    'articles' => $articles, 
    'page' => $page, 
    'totalPages' => $totalPages, 
    'sort' => $sort,
    'startPage' => $startPage,
    'endPage' => $endPage
]);

$smarty->display('category.tpl', "cat_{$slug}_{$page}_{$sort}");
