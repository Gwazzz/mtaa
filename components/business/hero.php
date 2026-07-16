<?php

$cover = !empty($business['cover_image'])
    ? BASE_URL . '/uploads/covers/' . e($business['cover_image'])
    : BASE_URL . '/assets/images/default-cover.jpg';

$logo = !empty($business['logo'])
    ? BASE_URL . '/uploads/logos/' . e($business['logo'])
    : BASE_URL . '/assets/images/default-logo.png';

?>

<div class="card border-0 shadow business-hero mb-4">

    <img
        src="<?= $cover ?>"
        class="business-cover"
        alt="<?= e($business['business_name']) ?>">

    <div class="hero-content text-center">

        <img
            src="<?= $logo ?>"
            class="business-logo"
            alt="<?= e($business['business_name']) ?>">

        <h1 class="business-title mt-3">

            <?= e($business['business_name']) ?>

        </h1>

        <div class="mt-2">

            <?php if(!empty($business['verified'])): ?>

                <span class="badge bg-success">

                    <i class="bi bi-patch-check-fill"></i>

                    Verified Business

                </span>

            <?php endif; ?>

            <?php if(!empty($business['category_name'])): ?>

                <span class="badge bg-primary">

                    <?= e($business['category_name']) ?>

                </span>

            <?php endif; ?>

        </div>

        <div class="hero-rating mt-3">

            <i class="bi bi-star-fill text-warning"></i>

            <?= number_format((float)$business['rating'],1) ?>

        </div>

        <div class="text-muted mt-2">

            <i class="bi bi-geo-alt-fill"></i>

            <?= e($business['city']) ?>

            <?php if(!empty($business['county'])): ?>

                , <?= e($business['county']) ?>

            <?php endif; ?>

        </div>

        <div class="text-muted mb-4">

            <i class="bi bi-eye-fill"></i>

            <?= number_format((int)$business['views']) ?>

            Views

        </div>

        <div class="business-actions">

            <?php if(!empty($business['phone'])): ?>

                <a
                    href="tel:<?= e($business['phone']) ?>"
                    class="btn btn-success">

                    <i class="bi bi-telephone-fill"></i>

                    Call

                </a>

            <?php endif; ?>

            <?php if(!empty($business['whatsapp'])): ?>

                <a
                    href="https://wa.me/<?= preg_replace('/\D/','',$business['whatsapp']) ?>"
                    target="_blank"
                    class="btn btn-success">

                    <i class="bi bi-whatsapp"></i>

                    WhatsApp

                </a>

            <?php endif; ?>

            <?php if(!empty($business['website'])): ?>

                <a
                    href="<?= e($business['website']) ?>"
                    target="_blank"
                    class="btn btn-primary">

                    <i class="bi bi-globe"></i>

                    Website

                </a>

            <?php endif; ?>

            <?php if(!empty($business['latitude']) && !empty($business['longitude'])): ?>

                <a
                    href="https://www.google.com/maps/dir/?api=1&destination=<?= $business['latitude'] ?>,<?= $business['longitude'] ?>"
                    target="_blank"
                    class="btn btn-outline-primary">

                    <i class="bi bi-sign-turn-right-fill"></i>

                    Directions

                </a>

            <?php endif; ?>

        </div>

    </div>

</div>