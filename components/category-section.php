<?php

use App\Services\CategoryService;

$categoryService = new CategoryService($pdo);
$categories = $categoryService->getFeatured();

?>

<section class="py-5">

    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold">
                    Browse Categories
                </h2>

                <p class="text-muted">
                    Discover businesses by category.
                </p>

            </div>

            <a href="<?= BASE_URL ?>/categories.php"
               class="btn btn-outline-primary">
                View All
            </a>

        </div>

        <div class="row">

            <?php foreach ($categories as $category): ?>

                <?php include __DIR__ . '/category-card.php'; ?>

            <?php endforeach; ?>

        </div>

    </div>

</section>