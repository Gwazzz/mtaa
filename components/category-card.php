<div class="col-lg-3 col-md-4 col-6 mb-4">

    <a
        href="<?= BASE_URL ?>/category/<?= e($category['slug']) ?>"
        class="text-decoration-none">

        <div class="card category-card h-100">

            <div class="card-body text-center">

                <div class="category-icon">

                    <i class="<?= e($category['icon']) ?>"></i>

                </div>

                <h5>

                    <?= e($category['name']) ?>

                </h5>

            </div>

        </div>

    </a>

</div>