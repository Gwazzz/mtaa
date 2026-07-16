<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('admin');

use App\Services\CategoryService;

$pageTitle = "Category Management";

$categoryService = new CategoryService($pdo);

$categories = $categoryService->getAll();

include '../partials/header.php';
include '../partials/sidebar.php';
?>

<div class="container-fluid p-4">

    <?php include '../partials/flash.php'; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2>Category Management</h2>

            <p class="text-muted mb-0">
                Manage business categories.
            </p>

        </div>

        <a
            href="create.php"
            class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            Add Category

        </a>

    </div>

    <div class="card shadow-sm">

        <div class="card-body">

            <input
                id="searchBox"
                type="text"
                class="form-control mb-3"
                placeholder="Search category...">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                    <tr>

                        <th width="70">Image</th>

                        <th>Name</th>

                        <th>Businesses</th>

                        <th>Status</th>

                        <th width="180">Actions</th>

                    </tr>

                    </thead>

                    <tbody id="categoryTable">

                    <?php foreach($categories as $category): ?>

                        <tr>

                            <td>

                                <?php if(!empty($category['image'])): ?>

                                    <img
                                        src="<?= BASE_URL ?>/uploads/categories/<?= e($category['image']) ?>"
                                        class="rounded"
                                        width="50">

                                <?php else: ?>

                                    <i class="<?= e($category['icon']) ?> fs-3"></i>

                                <?php endif; ?>

                            </td>

                            <td>

                                <strong>

                                    <?= e($category['name']) ?>

                                </strong>

                                <br>

                                <small class="text-muted">

                                    <?= e($category['slug']) ?>

                                </small>

                            </td>

                            <td>

                                <?= (int)$category['business_count'] ?>

                            </td>

                            <td>

                                <?= statusBadge($category['status']) ?>

                            </td>

                            <td>

                                <a
                                    href="edit.php?id=<?= $category['id'] ?>"
                                    class="btn btn-warning btn-sm">

                                    <i class="bi bi-pencil"></i>

                                </a>

                                <a
                                    href="delete.php?id=<?= $category['id'] ?>"
                                    class="btn btn-danger btn-sm">

                                    <i class="bi bi-trash"></i>

                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>
<script>

document
.getElementById('searchBox')
.addEventListener('keyup', function(){

    let value = this.value.toLowerCase();

    document
    .querySelectorAll('#categoryTable tr')
    .forEach(function(row){

        row.style.display =
            row.innerText.toLowerCase().includes(value)
            ? ''
            : 'none';

    });

});

</script>
<?php include '../partials/footer.php'; ?>