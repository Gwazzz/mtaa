<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

use App\Services\AdminService;

requireRole('admin');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: pending.php');
    exit;
}

$admin = new AdminService($pdo);

$admin->rejectBusiness((int)$_GET['id']);

$_SESSION['success'] = "Business rejected.";

header("Location: pending.php");
exit;