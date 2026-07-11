<?php

require_once 'includes/bootstrap.php';
require_once 'app/Services/BusinessService.php';

use App\Services\BusinessService;

$pageTitle = "Browse Locations";

$service = new BusinessService($pdo);

$locations = $service->getLocations();

include 'includes/header.php';
?>

<div class="container py-5">

<div class="text-center mb-5">

<h1>Browse by Location</h1>

<p class="text-muted">

Find businesses across Kenya.

</p>

</div>

<div class="row">