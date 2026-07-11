<?php

require_once 'includes/bootstrap.php';
require_once 'app/Services/BusinessService.php';

use App\Services\BusinessService;

$pageTitle = "Search Results";

$q = trim($_GET['q'] ?? '');
$category = (int)($_GET['category'] ?? 0);
$county = trim($_GET['county'] ?? '');

$service = new BusinessService($pdo);

$results = $service->search($q, $category, $county);

include 'includes/header.php';
?>

<div class="container py-5">

<h2 class="mb-4">

Search Results

</h2>

<p class="text-muted">

<?= count($results) ?> businesses found.

</p>

<div class="row">

<?php foreach($results as $business): ?>

<?php include 'components/business-card.php'; ?>

<?php endforeach; ?>

</div>

</div>

<?php include 'includes/footer.php'; ?>