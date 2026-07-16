<div class="col-lg-3 col-md-4 col-6 mb-4">

    <a
        href="<?= BASE_URL ?>/category.php?slug=<?= e($category['slug']) ?>"
        class="text-decoration-none">

        <div class="card category-card h-100 shadow-sm">

            <div class="card-body text-center">

                <div class="category-icon mb-3">

                    <i class="<?= e($category['icon']) ?>"></i>

                </div>

                <h5>
				

                    <?= e($category['name']) ?>

                </h5>

                <span class="badge bg-primary">

                    <?= (int)$category['business_count'] ?> Businesses

                </span>

            </div>

        </div>

    </a>

</div>