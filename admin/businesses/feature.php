<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

use App\Services\AdminService;

requireRole('admin');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: pending.php');
    exit;
}

$admin = new AdminService($pdo);

$admin->featureBusiness((int)$_GET['id']);

$_SESSION['success'] = "Business marked as featured.";

header("Location: view.php?id=" . (int)$_GET['id']);
exit;