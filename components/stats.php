<?php

// Total approved businesses
$stmt = $pdo->query("
    SELECT COUNT(*) AS total
    FROM businesses
    WHERE status = 'approved'
");
$totalBusinesses = $stmt->fetch()['total'];

// Total active categories
$stmt = $pdo->query("
    SELECT COUNT(*) AS total
    FROM categories
    WHERE status = 'active'
");
$totalCategories = $stmt->fetch()['total'];

// Total cities
$stmt = $pdo->query("
    SELECT COUNT(DISTINCT city) AS total
    FROM businesses
    WHERE status = 'approved'
");
$totalCities = $stmt->fetch()['total'];

// Total reviews
$stmt = $pdo->query("
    SELECT COUNT(*) AS total
    FROM reviews
");
$totalReviews = $stmt->fetch()['total'];

?>

<section class="py-5 bg-primary text-white">

    <div class="container">

        <div class="row text-center">

            <div class="col-md-3">

                <h2><?= number_format($totalBusinesses) ?></h2>

                <p>Businesses</p>

            </div>

            <div class="col-md-3">

                <h2><?= number_format($totalCategories) ?></h2>

                <p>Categories</p>

            </div>

            <div class="col-md-3">

                <h2><?= number_format($totalCities) ?></h2>

                <p>Cities</p>

            </div>

            <div class="col-md-3">

                <h2><?= number_format($totalReviews) ?></h2>

                <p>Reviews</p>

            </div>

        </div>

    </div>

</section>