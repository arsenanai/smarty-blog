<?php
$categories = $pdo
    ->query("SELECT id, name, slug FROM categories WHERE articles_count > 0 ORDER BY name")
    ->fetchAll();

$homeData = [];
foreach ($categories as $cat) {
    $stmt = $pdo->prepare("
        SELECT a.* 
        FROM articles a
        JOIN article_category ac ON a.id = ac.article_id AND a.created_at = ac.created_at
        WHERE ac.category_id = ? 
        ORDER BY ac.created_at DESC 
        LIMIT 3
    ");
    $stmt->execute([$cat['id']]);
    $articles = $stmt->fetchAll();

    if ($articles) {
        $homeData[] = [
            'category' => $cat,
            'articles' => $articles
        ];
    }
}

$smarty->assign('homeData', $homeData);
$smarty->display('home.tpl', 'home_index');
