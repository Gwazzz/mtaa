<?php

$sql = "
SELECT
    id,
    business_name,
    slug,
    logo,
    city,
    rating,
    verified,
    featured,
    views
FROM businesses
WHERE status = 'approved'
AND featured = 1
ORDER BY rating DESC, views DESC
LIMIT 6
";

$stmt = $pdo->query($sql);

$businesses = $stmt->fetchAll();

?>

<section class="py-5 bg-light">

    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold">
                    Featured Businesses
                </h2>

                <p class="text-muted">
                    Discover some of the highest-rated businesses on MTAA.
                </p>

            </div>

        </div>

        <div class="row">

            <?php if (!empty($businesses)): ?>

                <?php foreach ($businesses as $business): ?>

                    <?php include __DIR__ . '/business-card.php'; ?>

                <?php endforeach; ?>

            <?php else: ?>

                <?php include __DIR__ . '/empty-state.php'; ?>

            <?php endif; ?>

        </div>

    </div>

</section>