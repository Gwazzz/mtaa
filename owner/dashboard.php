<?php

require_once "../includes/bootstrap.php";
require_once "owner-auth.php";

$pageTitle = "Owner Dashboard";

$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT *
    FROM businesses
    WHERE owner_id = ?
    LIMIT 1
");

$stmt->execute([$userId]);

$business = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$business) {
    header("Location: add-business.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| Dashboard Statistics
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        views,
        rating,
        total_reviews,
        verified,
        featured,
        status
    FROM businesses
    WHERE owner_id = ?
    LIMIT 1
");

$stmt->execute([$userId]);

$stats = $stmt->fetch(PDO::FETCH_ASSOC);

include "../includes/header.php";
?>

<div class="container-fluid">

<div class="row">

<?php include "sidebar.php"; ?>

<div class="col-lg-10">

<div class="p-4">

<h2>

Welcome,
<?= e($_SESSION['fullname']); ?>

</h2>

<p class="text-muted">

Manage your business listing.

</p>

<div class="row mt-4">

<div class="col-md-3 mb-4">

<div class="card shadow-sm">

<div class="card-body">

<h6>Views</h6>

<h2><?= number_format($stats['views']) ?></h2>

</div>

</div>

</div>

<div class="col-md-3 mb-4">

<div class="card shadow-sm">

<div class="card-body">

<h6>Rating</h6>

<h2><?= $stats['rating'] ?> ⭐</h2>

</div>

</div>

</div>

<div class="col-md-3 mb-4">

<div class="card shadow-sm">

<div class="card-body">

<h6>Reviews</h6>

<h2><?= $stats['total_reviews'] ?></h2>

</div>

</div>

</div>

<div class="col-md-3 mb-4">

<div class="card shadow-sm">

<div class="card-body">

<h6>Status</h6>

<?php

$statusClass = match($stats['status']) {
    'approved' => 'success',
    'pending' => 'warning',
    'rejected' => 'danger',
    default => 'secondary'
};

?>

<span class="badge bg-<?= $statusClass ?>">
<?= ucfirst($stats['status']) ?>
</span>

</div>

</div>

</div>

</div>
<div class="row">

<div class="col-md-6">

<div class="card shadow-sm mb-4">

<div class="card-header">

Business Status

</div>

<div class="card-body">

<p>

Verified

<?php if($stats['verified']) : ?>

<span class="badge bg-success">

Yes

</span>

<?php else: ?>

<span class="badge bg-secondary">

No

</span>

<?php endif; ?>

</p>

<p>

Featured

<?php if($stats['featured']) : ?>

<span class="badge bg-warning text-dark">

Yes

</span>

<?php else: ?>

<span class="badge bg-secondary">

No

</span>

<?php endif; ?>

</p>

</div>

</div>

</div>
<div class="col-md-6">

<div class="card shadow-sm mb-4">

<div class="card-header">

Quick Actions

</div>

<div class="card-body">

<a
href="edit-business.php"
class="btn btn-primary mb-2 w-100">

Edit Business

</a>

<a
href="gallery.php"
class="btn btn-success mb-2 w-100">

Manage Gallery

</a>

<a
href="services.php"
class="btn btn-info mb-2 w-100">

Services

</a>

<a
href="hours.php"
class="btn btn-warning mb-2 w-100">

Business Hours

</a>

<a
href="../business/<?= e($business['slug']) ?>"
class="btn btn-dark w-100">

View Listing

</a>

</div>

</div>

</div>

</div>
</div>

</div>

</div>

</div>

<?php include "../includes/footer.php"; ?>