<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('admin');

use App\Services\AdminService;

$adminService = new AdminService($pdo);

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {

    $adminService->suspendUser($id);

    setFlash('success', 'User suspended successfully.');

}

header('Location: index.php');
exit;