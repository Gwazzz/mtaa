<?php

require_once __DIR__ . "/../includes/bootstrap.php";
require_once __DIR__ . "/../app/Services/BusinessService.php";
require_once "admin-auth.php";

use App\Services\BusinessService;

$service = new BusinessService($pdo);

$id = (int)($_GET['id'] ?? 0);

$service->approve($id);

header("Location: businesses.php");
exit;