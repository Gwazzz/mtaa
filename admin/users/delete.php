<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('admin');

use App\Services\AdminService;

$adminService = new AdminService($pdo);

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {

    if ($adminService->deleteUser($id)) {

        setFlash('success', 'User deleted successfully.');

    } else {

        setFlash(
            'danger',
            'Cannot delete a user who owns businesses.'
        );

    }

}

header('Location: index.php');
exit;