<?php

$sql = "
SELECT
    b.*,
    c.name AS category_name
FROM businesses b
LEFT JOIN categories c
    ON c.id = b.category_id
WHERE
    b.status = 'approved'
    AND b.featured = 1
ORDER BY
    b.rating DESC,
    b.views DESC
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