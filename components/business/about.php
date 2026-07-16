<div class="card shadow-sm business-section">

    <div class="card-header">

        <span class="section-title">

            About

        </span>

    </div>

    <div class="card-body">

        <?php if(!empty($business['description'])): ?>

            <p class="mb-0">

                <?= nl2br(e($business['description'])) ?>

            </p>

        <?php else: ?>

            <p class="text-muted mb-0">

                This business has not added a description yet.

            </p>

        <?php endif; ?>

    </div>

</div>