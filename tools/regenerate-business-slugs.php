<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../app/Services/SlugService.php';

use App\Services\SlugService;

$slugService = new SlugService($pdo);

echo "<h2>Regenerating Business Slugs...</h2>";

$businesses = $pdo->query("
    SELECT id, business_name
    FROM businesses
    ORDER BY id ASC
")->fetchAll(PDO::FETCH_ASSOC);

$count = 0;

foreach ($businesses as $business) {

    $slug = $slugService->generate(
        'businesses',
        'slug',
        $business['business_name'],
        $business['id']
    );

    $stmt = $pdo->prepare("
        UPDATE businesses
        SET slug = ?
        WHERE id = ?
    ");

    $stmt->execute([
        $slug,
        $business['id']
    ]);

    echo "{$business['business_name']} → {$slug}<br>";

    $count++;
}

echo "<hr>";
echo "<strong>{$count} business slugs regenerated successfully.</strong>";