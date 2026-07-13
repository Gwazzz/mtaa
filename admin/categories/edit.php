<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('admin');

use App\Services\CategoryService;
use App\Services\UploadService;

$pageTitle = "Edit Category";

$categoryService = new CategoryService($pdo);
$uploadService   = new UploadService();

$id = (int)($_GET['id'] ?? 0);

$category = $categoryService->getById($id);

if (!$category) {

    setFlash('danger', 'Category not found.');

    header("Location: index.php");

    exit;

}

$errors = [];

$data = $category;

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

    if ($categoryService->slugExists($data['slug'], $id)) {
        $errors[] = "Slug already exists.";
    }
if(!empty($category['image'])): ?>

<div class="mb-3">

    <img
        src="<?= BASE_URL ?>/uploads/categories/<?= e($category['image']) ?>"
        width="120"
        class="rounded shadow">

</div>

<?php endif; 
    /*
     * Upload a replacement image
     */
    if (!empty($_FILES['image']['name'])) {

        try {

            /*
             * Delete the old image
             */
            if (!empty($category['image'])) {

                $uploadService->delete(
                    'categories',
                    $category['image']
                );

            }

            $data['image'] = $uploadService
                ->uploadCategoryImage($_FILES['image']);

        } catch (Exception $e) {

            $errors[] = $e->getMessage();

        }

    } else {

        /*
         * Keep existing image
         */
        $data['image'] = $category['image'];

    }

    if (empty($errors)) {

        $categoryService->update($id, $data);

        setFlash(
            'success',
            'Category updated successfully.'
        );

        header("Location: index.php");

        exit;

    }

}

include '../partials/header.php';
include '../partials/sidebar.php';
?>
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