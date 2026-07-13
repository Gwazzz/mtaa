<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('admin');

use App\Services\CategoryService;
use App\Services\UploadService;

$pageTitle = "Add Category";

$categoryService = new CategoryService($pdo);
$uploadService   = new UploadService();

$errors = [];

$data = [
    'name' => '',
    'slug' => '',
    'icon' => 'bi bi-grid',
    'description' => '',
    'sort_order' => 0,
    'status' => 'active'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data['name'] = trim($_POST['name']);
    $data['slug'] = trim($_POST['slug']);
    $data['icon'] = trim($_POST['icon']);
    $data['description'] = trim($_POST['description']);
    $data['sort_order'] = (int)$_POST['sort_order'];
    $data['status'] = $_POST['status'];

    if ($data['name'] === '') {
        $errors[] = "Category name is required.";
    }

    if ($data['slug'] === '') {
        $data['slug'] = $categoryService->generateSlug($data['name']);
    }

    if ($categoryService->slugExists($data['slug'])) {
        $errors[] = "Slug already exists.";
    }

    if (!empty($_FILES['image']['name'])) {

        try {

            $data['image'] = $uploadService
                ->uploadCategoryImage($_FILES['image']);

        } catch(Exception $e){

            $errors[] = $e->getMessage();

        }

    }

    if(empty($errors)){

        $categoryService->create($data);

        setFlash(
            'success',
            'Category created successfully.'
        );

        header("Location: index.php");

        exit;

    }

}

include '../partials/header.php';
include '../partials/sidebar.php';
?>
<div class="container-fluid p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2>Add Category</h2>

            <p class="text-muted">
                Create a new business category.
            </p>

        </div>

        <a href="index.php" class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>

            Back

        </a>

    </div>

    <?php if (!empty($errors)): ?>

        <div class="alert alert-danger">

            <ul class="mb-0">

                <?php foreach ($errors as $error): ?>

                    <li><?= e($error) ?></li>

                <?php endforeach; ?>

            </ul>

        </div>

    <?php endif; ?>

    <div class="card shadow-sm">

        <div class="card-body">

            <form method="post" enctype="multipart/form-data">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Category Name

                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="<?= e($data['name']) ?>"
                            required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Slug

                        </label>

                        <input
                            type="text"
                            name="slug"
                            class="form-control"
                            value="<?= e($data['slug']) ?>">

                    </div>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Bootstrap Icon

                    </label>

                    <input
                        type="text"
                        name="icon"
                        class="form-control"
                        value="<?= e($data['icon']) ?>"
                        placeholder="bi bi-shop">

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Description

                    </label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="4"><?= e($data['description']) ?></textarea>

                </div>

                <div class="row">

                    <div class="col-md-4 mb-3">

                        <label class="form-label">

                            Sort Order

                        </label>

                        <input
                            type="number"
                            name="sort_order"
                            class="form-control"
                            value="<?= e($data['sort_order']) ?>">

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">

                            Status

                        </label>

                        <select
                            name="status"
                            class="form-select">

                            <option value="active">Active</option>

                            <option value="inactive">Inactive</option>

                        </select>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">

                            Category Image

                        </label>

                        <input
                            type="file"
                            name="image"
                            class="form-control">

                    </div>

                </div>

                <button class="btn btn-primary">

                    <i class="bi bi-check-circle"></i>

                    Save Category

                </button>

            </form>

        </div>

    </div>

</div>

<?php include '../partials/footer.php'; ?>