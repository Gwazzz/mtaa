<div class="col-lg-4 col-md-6 mb-4">

    <div class="card business-card h-100 shadow-sm">

        <?php if(!empty($business['logo'])): ?>

            <img
                src="<?= BASE_URL ?>/uploads/logos/<?= htmlspecialchars($business['logo']) ?>"
                class="card-img-top"
                alt="<?= htmlspecialchars($business['business_name']) ?>"
                style="height:220px;object-fit:cover;">

        <?php else: ?>

            <img
                src="<?= BASE_URL ?>/assets/images/placeholders/business.jpg"
                class="card-img-top"
                alt="Business">

        <?php endif; ?>

        <div class="card-body">

            <h5 class="card-title">

                <?= htmlspecialchars($business['business_name']) ?>

            </h5>

            <p class="text-muted">

                <i class="fa-solid fa-location-dot"></i>

                <?= htmlspecialchars($business['city']) ?>

            </p>

            <p>

                ⭐ <?= number_format((float)$business['rating'],1) ?>/5

            </p>

            <?php if($business['verified']): ?>

                <span class="badge bg-primary">

                    Verified

                </span>

            <?php endif; ?>

            <?php if($business['featured']): ?>

                <span class="badge bg-warning text-dark">

                    Featured

                </span>

            <?php endif; ?>

            <p class="mt-3 text-muted">

                <i class="fa-solid fa-eye"></i>

                <?= (int)$business['views'] ?> Views

            </p>

        </div>

        <div class="card-footer bg-white border-0">

            <a
                href="<?= BASE_URL ?>/business/<?= urlencode($business['slug']) ?>"
                class="btn btn-primary w-100">

                View Business

            </a>

        </div>

    </div>

</div>