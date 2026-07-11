<?php

require_once 'includes/bootstrap.php';

require_once 'app/Services/CategoryService.php';
require_once 'app/Services/BusinessService.php';

use App\Services\CategoryService;
use App\Services\BusinessService;

$slug = $_GET['slug'] ?? '';

$categoryService = new CategoryService($pdo);
$businessService = new BusinessService($pdo);

$category = $categoryService->findBySlug($slug);

if (!$category) {
    http_response_code(404);
    include '404.php';
    exit;
}

$pageTitle = $category['name'];

$businesses = $businessService->getByCategory($category['id']);

include 'includes/header.php';
?>

<div class="container py-5">

    <div class="mb-5">

        <h1><?= e($category['name']) ?></h1>

        <p class="text-muted">

            <?= count($businesses) ?> businesses found

        </p>

    </div>

    <div class="row">

        <?php foreach($businesses as $business): ?>

            <?php include 'components/business-card.php'; ?>

        <?php endforeach; ?>

    </div>

</div>

<?php include 'includes/footer.php'; ?>