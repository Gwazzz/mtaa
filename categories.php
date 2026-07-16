<?php

require_once 'includes/bootstrap.php';

use App\Services\CategoryService;

$pageTitle = "Browse Categories";

$categoryService = new CategoryService($pdo);

$categories = $categoryService->getAll();

include 'includes/header.php';

?>

<div class="container py-5">

    <div class="text-center mb-5">

        <h1 class="fw-bold">

            Browse Categories

        </h1>

        <p class="text-muted">

            Find businesses by category.

        </p>

    </div>
<div class="row justify-content-center mb-5">

    <div class="col-md-6">

        <input
            type="text"
            id="categorySearch"
            class="form-control form-control-lg"
            placeholder="Search categories...">

    </div>

</div>
    <div class="row">

        <?php foreach($categories as $category): ?>

            <?php include 'components/category-card.php'; ?>

        <?php endforeach; ?>

    </div>

</div>
<script src="<?= url('assets/js/categories.js') ?>"></script>
<?php include 'includes/footer.php'; ?>