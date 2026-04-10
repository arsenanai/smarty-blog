<?php
declare(strict_types=1);

require_once __DIR__ . '/src/bootstrap.php';

use App\Core\Database;

$maxRetries = 30;
for ($retryCount = 1; $retryCount <= $maxRetries; $retryCount++) {
    try {
        $pdo = (new Database())->getConnection();
        break;
    } catch (\RuntimeException $e) {
        echo "Waiting for database... ($retryCount/$maxRetries)\n";
        sleep(2);
    }
    if ($retryCount === $maxRetries) {
        exit("Could not connect to the database after $maxRetries attempts.\n");
    }
}

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec("SET unique_checks=0; SET foreign_key_checks=0; SET autocommit=0;");
$pdo->exec("TRUNCATE articles; TRUNCATE categories; TRUNCATE article_category;");

$cats = [
    ['Technology', 'technology', 'Tech'],
    ['Design',     'design',     'UX'],
    ['Development','development','Code'],
    ['Business',   'business',   'Biz'],
    ['Science',    'science',    'Sci'],
];

$catIds = [];
$totalRowsPerCat = 1000000;
foreach ($cats as $c) {
    $pdo->prepare("INSERT INTO categories (name, slug, description, articles_count) VALUES (?, ?, ?, ?)")
        ->execute([...$c, $totalRowsPerCat]);
    $catIds[] = $pdo->lastInsertId();
}

$batchSize = 2500;
$baseTime = time() - 31536000;
$poolSize = 500;
$adjectives = ['The Future of', 'Advanced', 'Modern', 'Global', 'Smart', 'Essential', 'Key', 'Strategic', 'Innovations in'];
$nouns = ['Technology', 'Design', 'Development', 'Business', 'Science', 'Data', 'Systems', 'Solutions'];
$loremText = "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. Curabitur pretium tincidunt lacus. Nulla gravida orci a odio. Nullam varius, turpis et commodo pharetra, est eros bibendum elit, nec luctus magna felis sollicitudin mauris. Integer in mauris eu nibh euismod gravida. Duis ac tellus et risus vulputate vehicula. Donec lobortis risus a elit. Etiam tempor. Ut ullamcorper, ligula eu tempor congue, eros est euismod turpis, id tincidunt sapien risus a quam. Maecenas fermentum consequat mi. Donec fermentum. Pellentesque malesuada nulla a mi. Duis sapien sem, aliquet nec, commodo eget, consequat quis, neque. Aliquam faucibus, elit ut dictum aliquet, felis nisl adipiscing sapien, sed rhoncus lacus sem vel sit amet metus.";
$words = array_values(array_filter(explode(' ', str_replace([',', '.'], '', $loremText))));

$tPool = []; $dPool = []; $bPool = [];
for ($k = 0; $k < $poolSize; $k++) {
    $tPool[] = $adjectives[array_rand($adjectives)] . ' ' . $nouns[array_rand($nouns)] . ' ' . rand(100, 999);
    $startD = rand(0, count($words) - 25);
    $dPool[] = implode(' ', array_slice($words, $startD, 20)) . '.';
    $paragraphs = [];
    for ($p=0; $p < rand(3, 5); $p++) {
        $startB = rand(0, count($words) - 55);
        $paragraphs[] = implode(' ', array_slice($words, $startB, rand(40, 60)));
    }
    $bPool[] = implode("\n\n", $paragraphs);
}

foreach ($catIds as $catIndex => $catId) {
    echo "Seeding Category " . ($catIndex + 1) . "/" . count($catIds) . "...\n";
    for ($i = 0; $i < $totalRowsPerCat; $i += $batchSize) {
        $articles = []; $links = [];
        $articlePlaceholders = []; $linkPlaceholders = [];
        for ($j = 0; $j < $batchSize; $j++) {
            $id = $catId * 10000000 + $i + $j;
            $views = rand(0, 50000);
            $ts = date('Y-m-d H:i:s', $baseTime + rand(0, 31536000));
            $pIdx = $id % $poolSize;
            $articlePlaceholders[] = "(?,?,?,?,?,?,?)";
            array_push($articles, $tPool[$pIdx], "slug-$id", $dPool[$pIdx], $bPool[$pIdx], "https://picsum.photos/seed/$id/800/400", $views, $ts);
        }
        $pdo->prepare("INSERT INTO articles (title, slug, description, body, image, views, created_at) VALUES " . implode(',', $articlePlaceholders))->execute($articles);
        $firstId = $pdo->lastInsertId();
        for ($j = 0; $j < $batchSize; $j++) {
            $linkPlaceholders[] = "(?,?,?,?)";
            $idx = $j * 7;
            array_push($links, $firstId + $j, $catId, $articles[$idx + 6], $articles[$idx + 5]);
        }
        $pdo->prepare("INSERT INTO article_category (article_id, category_id, created_at, views) VALUES " . implode(',', $linkPlaceholders))->execute($links);
        $pdo->exec("COMMIT");
        unset($articles, $links, $articlePlaceholders, $linkPlaceholders);
        echo "Progress: " . round((($i + $batchSize) / $totalRowsPerCat) * 100, 0) . "%   \r";
    }
}
$pdo->exec("SET unique_checks=1; SET foreign_key_checks=1; SET autocommit=1;");
echo "\nDONE\n";