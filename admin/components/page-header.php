<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2><?= e($title) ?></h2>

        <?php if (!empty($subtitle)): ?>

            <p class="text-muted mb-0">
                <?= e($subtitle) ?>
            </p>

        <?php endif; ?>

    </div>

    <?php if (!empty($actions)): ?>

        <div>

            <?= $actions ?>

        </div>

    <?php endif; ?>

</div>