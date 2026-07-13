<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('admin');

use App\Services\AdminService;

$adminService = new AdminService($pdo);

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {

    $adminService->activateUser($id);

    setFlash('success', 'User activated successfully.');

}

header('Location: index.php');
exit;