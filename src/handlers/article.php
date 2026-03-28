<?php
$pdo->prepare("UPDATE articles SET views = views + 1 WHERE slug = ?")->execute([$slug]);
$stmt = $pdo->prepare("SELECT * FROM articles WHERE slug = ?");
$stmt->execute([$slug]);
$article = $stmt->fetch();

if (!$article) {
    http_response_code(404);
    $smarty->display('404.tpl');
    exit;
}

$pdo->prepare("UPDATE article_category SET views = views + 1 WHERE article_id = ?")->execute([$article['id']]);

$stmt = $pdo->prepare('SELECT c.* FROM categories c JOIN article_category ac ON c.id = ac.category_id WHERE ac.article_id = ?');
$stmt->execute([$article['id']]);
$articleCategories = $stmt->fetchAll();

$similarArticles = [];
if (!empty($articleCategories)) {
    $catId = $articleCategories[0]['id'];
    $stmt = $pdo->prepare("
        SELECT a.* 
        FROM articles a
        JOIN article_category ac ON a.id = ac.article_id
        WHERE ac.category_id = ? AND ac.article_id != ? 
        ORDER BY ac.created_at DESC 
        LIMIT 3
    ");
    $stmt->execute([$catId, $article['id']]);
    $similarArticles = $stmt->fetchAll();
}

$smarty->assign(['article' => $article, 'categories' => $articleCategories, 'similarArticles' => $similarArticles]);
$smarty->display('article.tpl', "art_{$slug}");
