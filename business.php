<?php

require_once 'includes/bootstrap.php';

require_once 'app/Services/BusinessService.php';

use App\Services\BusinessService;

$slug = $_GET['slug'] ?? '';

$service = new BusinessService($pdo);

$business = $service->findBySlug($slug);

if (!$business) {

    http_response_code(404);

    include '404.php';

    exit;
}

$pageTitle = $business['business_name'];

include 'includes/header.php';
?>

<div class="container py-5">

<div class="row">

<div class="col-lg-8">

<?php if($business['cover_image']): ?>

<img
src="<?= BASE_URL ?>/uploads/covers/<?= e($business['cover_image']) ?>"
class="img-fluid rounded mb-4">

<?php endif; ?>

<h1>

<?= e($business['business_name']) ?>

</h1>

<p class="text-muted">

<?= e($business['category_name']) ?>

</p>

<p>

<?= nl2br(e($business['description'])) ?>

</p>
<?php if($business['latitude'] && $business['longitude']): ?>

<div class="mt-5">

<h3>Location</h3>

<iframe
width="100%"
height="450"
style="border:0"
loading="lazy"
allowfullscreen
src="https://maps.google.com/maps?q=<?= $business['latitude'] ?>,<?= $business['longitude'] ?>&z=15&output=embed">

</iframe>

</div>

<?php endif; ?>
<a
href="https://www.google.com/maps/dir/?api=1&destination=<?= $business['latitude'] ?>,<?= $business['longitude'] ?>"
target="_blank"
class="btn btn-success mt-3">

🧭 Get Directions

</a>
</div>

<div class="col-lg-4">

<div class="card shadow">

<div class="card-body">

<?php if($business['logo']): ?>

<img
src="<?= BASE_URL ?>/uploads/logos/<?= e($business['logo']) ?>"
class="img-fluid rounded mb-3">

<?php endif; ?>

<h5>Contact</h5>

<p>

📞 <?= e($business['phone']) ?>

</p>

<?php if($business['whatsapp']): ?>

<p>

WhatsApp

<br>

<a
target="_blank"
href="https://wa.me/<?= preg_replace('/\D/','',$business['whatsapp']) ?>">

<?= e($business['whatsapp']) ?>

</a>

</p>

<?php endif; ?>

<?php if($business['email']): ?>

<p>

<?= e($business['email']) ?>

</p>

<?php endif; ?>

<?php if($business['website']): ?>

<p>

<a
target="_blank"
href="<?= e($business['website']) ?>">

Visit Website

</a>

</p>

<?php endif; ?>

<p>

<?= e($business['address']) ?>

</p>

<p>

<?= e($business['city']) ?>,
<?= e($business['county']) ?>
<php $service->incrementViews($business['id']);?>
</p>

</div>

</div>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>