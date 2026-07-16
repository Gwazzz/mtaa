<div class="col-lg-4 mb-4">

    <div class="card h-100 shadow-sm">

        <?php if (!empty($business['cover_image'])): ?>

            <img
                src="<?= BASE_URL ?>/uploads/covers/<?= e($business['cover_image']) ?>"
                class="card-img-top"
                style="height:200px;object-fit:cover;">

        <?php endif; ?>

        <div class="card-body">

            <h5><?= e($business['business_name']) ?></h5>

            <p class="text-muted">
                <?php
                $location = array_filter([
                    $business['city'] ?? '',
                    $business['county'] ?? ''
                ]);

                echo e(implode(', ', $location));
                ?>
            </p>

            <p>
                ⭐ <?= number_format((float)($business['rating'] ?? 0), 1) ?>
            </p>

            <a
                href="<?= BASE_URL ?>/<?= e($business['slug']) ?>"
                class="btn btn-primary">
                View Business
            </a>

        </div>

    </div>

</div>