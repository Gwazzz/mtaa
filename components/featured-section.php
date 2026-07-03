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
WHERE status='approved'
AND featured=1
ORDER BY rating DESC, views DESC
LIMIT 6
";

$result = $conn->query($sql);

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

            <?php

            if($result && $result->num_rows > 0):

                while($business = $result->fetch_assoc()):

                    include __DIR__ . '/business-card.php';

                endwhile;

            else:

                include __DIR__ . '/empty-state.php';

            endif;

            ?>

        </div>

    </div>

</section>