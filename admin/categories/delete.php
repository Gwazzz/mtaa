<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('admin');

use App\Services\CategoryService;
use App\Services\UploadService;

$categoryService = new CategoryService($pdo);
$uploadService   = new UploadService();

$id = (int)($_GET['id'] ?? 0);

$category = $categoryService->getById($id);

if (!$category) {

    setFlash('danger', 'Category not found.');

    header("Location: index.php");

    exit;

}

/*
|--------------------------------------------------------------------------
| Prevent deleting categories that still have businesses
|--------------------------------------------------------------------------
*/

if ($categoryService->businessCount($id) > 0) {

    setFlash(
        'danger',
        'Cannot delete a category that contains businesses.'
    );

    header("Location: index.php");

    exit;

}

/*
|--------------------------------------------------------------------------
| Delete image
|--------------------------------------------------------------------------
*/

if (!empty($category['image'])) {

    $uploadService->delete(
        'categories',
        $category['image']
    );

}

/*
|--------------------------------------------------------------------------
| Delete category
|--------------------------------------------------------------------------
*/

$categoryService->delete($id);

setFlash(
    'success',
    'Category deleted successfully.'
);

header("Location: index.php");

exit;