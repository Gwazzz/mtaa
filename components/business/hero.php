<?php

$cover = !empty($business['cover_image'])
    ? BASE_URL . '/uploads/covers/' . e($business['cover_image'])
    : BASE_URL . '/assets/images/default-cover.jpg';

$logo = !empty($business['logo'])
    ? BASE_URL . '/uploads/logos/' . e($business['logo'])
    : BASE_URL . '/assets/images/default-logo.png';

?>

<div class="card border-0 shadow-sm mb-4">

    <img
        src="<?= $cover ?>"
        class="card-img-top"
        style="height:280px;object-fit:cover;"
        alt="<?= e($business['business_name']) ?>">

    <div class="card-body">

        <div class="row align-items-center">

            <div class="col-md-2 text-center">

                <img
                    src="<?= $logo ?>"
                    class="rounded shadow"
                    style="width:120px;height:120px;object-fit:cover;">

            </div>

            <div class="col-md-10">

                <h1 class="fw-bold">

                    <?= e($business['business_name']) ?>

                </h1>

                <div class="mb-2">

                    <?php if (!empty($business['category_name'])): ?>

                        <span class="badge bg-primary">

                            <?= e($business['category_name']) ?>

                        </span>

                    <?php endif; ?>

                    <?php if (!empty($business['verified'])): ?>

                        <span class="badge bg-success">

                            ✓ Verified

                        </span>

                    <?php endif; ?>

                </div>

                <div class="text-warning fs-5">

                    ★ <?= number_format((float)$business['rating'],1) ?>

                </div>

                <div class="text-muted mt-2">

                    📍

                    <?= e($business['city']) ?>

                    <?php if (!empty($business['county'])): ?>

                        , <?= e($business['county']) ?>

                    <?php endif; ?>

                </div>

                <div class="text-muted">

                    👁 <?= number_format((int)$business['views']) ?>

                    views

                </div>

            </div>

        </div>

    </div>

</div>