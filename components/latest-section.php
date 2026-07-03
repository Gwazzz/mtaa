<?php

$sql = "
SELECT
    id,
    business_name,
    slug,
    logo,
    cover_image,
    city,
    rating,
    verified,
    featured,
    views
FROM businesses
WHERE status='approved'
ORDER BY created_at DESC
LIMIT 6
";

$result = $conn->query($sql);

?>

<section class="py-5">

    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold">
                    New Businesses
                </h2>

                <p class="text-muted">
                    Recently added businesses across Kenya.
                </p>

            </div>

        </div>

        <div class="row">

            <?php

            if($result && $result->num_rows){

                while($business = $result->fetch_assoc()){

                    include __DIR__ . "/business-card.php";

                }

            }else{

                include __DIR__ . "/empty-state.php";

            }

            ?>

        </div>

    </div>

</section>