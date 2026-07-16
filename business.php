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

/* Count page view */
$service->incrementViews($business['id']);

$pageTitle = $business['business_name'];

include 'includes/header.php';
?>

<div class="container py-5">

    <div class="row">

        <!-- LEFT COLUMN -->
        <div class="col-lg-8">

            <?php if (!empty($business['cover_image'])): ?>

                <img
                    src="<?= BASE_URL ?>/uploads/covers/<?= e($business['cover_image']) ?>"
                    class="img-fluid rounded shadow mb-4"
                    alt="<?= e($business['business_name']) ?>">

            <?php endif; ?>

            <h1 class="fw-bold mb-2">
                <?= e($business['business_name']) ?>
            </h1>

            <?php if (!empty($business['category_name'])): ?>

                <p class="text-muted fs-5">
                    <?= e($business['category_name']) ?>
                </p>

            <?php endif; ?>

            <div class="mb-3">

                <span class="badge bg-warning text-dark">

                    ⭐ <?= number_format((float)($business['rating'] ?? 0), 1) ?>

                </span>

                <?php if (!empty($business['verified'])): ?>

                    <span class="badge bg-success">
                        ✓ Verified
                    </span>

                <?php endif; ?>

            </div>

            <hr>

            <h4>About</h4>

            <p>

                <?= nl2br(e($business['description'] ?? 'No description available.')) ?>

            </p>

            <?php if (!empty($business['latitude']) && !empty($business['longitude'])): ?>

                <div class="mt-5">

                    <h4>Location</h4>

                    <iframe
                        width="100%"
                        height="450"
                        style="border:0;"
                        loading="lazy"
                        allowfullscreen
                        src="https://maps.google.com/maps?q=<?= $business['latitude'] ?>,<?= $business['longitude'] ?>&z=15&output=embed">
                    </iframe>

                    <a
                        href="https://www.google.com/maps/dir/?api=1&destination=<?= $business['latitude'] ?>,<?= $business['longitude'] ?>"
                        target="_blank"
                        class="btn btn-success mt-3">

                        🗺️ Get Directions

                    </a>

                </div>

            <?php endif; ?>

        </div>

        <!-- RIGHT COLUMN -->

        <div class="col-lg-4">

            <div class="card shadow">

                <div class="card-body">

                    <?php if (!empty($business['logo'])): ?>

                        <img
                            src="<?= BASE_URL ?>/uploads/logos/<?= e($business['logo']) ?>"
                            class="img-fluid rounded mb-4"
                            alt="<?= e($business['business_name']) ?>">

                    <?php endif; ?>

                    <h4 class="mb-3">

                        Contact Information

                    </h4>

                    <?php if (!empty($business['phone'])): ?>

                        <p>

                            📞

                            <a href="tel:<?= e($business['phone']) ?>">

                                <?= e($business['phone']) ?>

                            </a>

                        </p>

                    <?php endif; ?>

                    <?php if (!empty($business['whatsapp'])): ?>

                        <p>

                            💬

                            <a
                                target="_blank"
                                href="https://wa.me/<?= preg_replace('/\D/', '', $business['whatsapp']) ?>">

                                <?= e($business['whatsapp']) ?>

                            </a>

                        </p>

                    <?php endif; ?>

                    <?php if (!empty($business['email'])): ?>

                        <p>

                            ✉️

                            <a href="mailto:<?= e($business['email']) ?>">

                                <?= e($business['email']) ?>

                            </a>

                        </p>

                    <?php endif; ?>

                    <?php if (!empty($business['website'])): ?>

                        <p>

                            🌐

                            <a
                                href="<?= e($business['website']) ?>"
                                target="_blank">

                                Visit Website

                            </a>

                        </p>

                    <?php endif; ?>

                    <?php if (!empty($business['address'])): ?>

                        <hr>

                        <h5>Address</h5>

                        <p>

                            <?= e($business['address']) ?>

                        </p>

                    <?php endif; ?>

                    <?php
                    $location = array_filter([
                        $business['city'] ?? '',
                        $business['county'] ?? ''
                    ]);

                    if (!empty($location)):
                    ?>

                        <p class="text-muted">

                            📍 <?= e(implode(', ', $location)) ?>

                        </p>

                    <?php endif; ?>

                    <hr>

                    <p class="mb-0">

                        👁️

                        <?= number_format((int)($business['views'] ?? 0)) ?>

                        views

                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include 'includes/footer.php'; ?>