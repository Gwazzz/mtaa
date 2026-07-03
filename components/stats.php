<?php

$totalBusinesses =
$conn->query("
SELECT COUNT(*)
AS total
FROM businesses
WHERE status='approved'
")->fetch_assoc()['total'];

$totalCategories =
$conn->query("
SELECT COUNT(*)
AS total
FROM categories
WHERE status='active'
")->fetch_assoc()['total'];

$totalCities =
$conn->query("
SELECT COUNT(DISTINCT city)
AS total
FROM businesses
WHERE status='approved'
")->fetch_assoc()['total'];

$totalReviews =
$conn->query("
SELECT COUNT(*)
AS total
FROM reviews
")->fetch_assoc()['total'];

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