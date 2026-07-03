<?php

require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

include 'includes/header.php';

/*
|--------------------------------------------------------------------------
| Popular Categories
|--------------------------------------------------------------------------
*/

$categories = $conn->query("
    SELECT *
    FROM categories
    WHERE status='active'
    ORDER BY name ASC
    LIMIT 8
");

/*
|--------------------------------------------------------------------------
| Featured Businesses
|--------------------------------------------------------------------------
*/

$featured = $conn->query("
    SELECT
        businesses.*,
        categories.name AS category_name
    FROM businesses
    LEFT JOIN categories
        ON businesses.category_id = categories.id
    WHERE businesses.status='approved'
      AND businesses.featured=1
    ORDER BY businesses.created_at DESC
    LIMIT 6
");

/*
|--------------------------------------------------------------------------
| Latest Businesses
|--------------------------------------------------------------------------
*/

$latest = $conn->query("
    SELECT
        businesses.*,
        categories.name AS category_name
    FROM businesses
    LEFT JOIN categories
        ON businesses.category_id = categories.id
    WHERE businesses.status='approved'
    ORDER BY businesses.created_at DESC
    LIMIT 8
");
?>

<!-- HERO -->

<section class="bg-primary text-white rounded-4 p-5 mb-5 shadow">

    <div class="text-center">

        <h1 class="display-4 fw-bold">
            Find Trusted Businesses Near You
        </h1>

        <p class="lead">
            Discover restaurants, shops, services, professionals and more.
        </p>

    </div>

    <form action="<?= url('search.php'); ?>" method="GET">

        <div class="row mt-4">

            <div class="col-md-5 mb-3">

                <input
                    type="text"
                    class="form-control form-control-lg"
                    name="keyword"
                    placeholder="What are you looking for?">

            </div>

            <div class="col-md-5 mb-3">

                <input
                    type="text"
                    class="form-control form-control-lg"
                    name="location"
                    placeholder="Location">

            </div>

            <div class="col-md-2 mb-3">

                <button class="btn btn-success btn-lg w-100">

                    <i class="fa fa-search"></i>

                    Search

                </button>

            </div>

        </div>

    </form>

</section>

<!-- CATEGORIES -->

<h2 class="mb-4">

Popular Categories

</h2>

<div class="row">

<?php while($cat = $categories->fetch_assoc()) { ?>

<div class="col-lg-3 col-md-4 col-6 mb-4">

<a
href="<?= categoryUrl($cat['slug']); ?>"
class="text-decoration-none">

<div class="card text-center shadow-sm h-100">

<div class="card-body">

<i class="<?= e($cat['icon']); ?> fa-2x text-primary mb-3"></i>

<h5>

<?= e($cat['name']); ?>

</h5>

</div>

</div>

</a>

</div>

<?php } ?>

</div>

<!-- FEATURED -->

<h2 class="mt-5 mb-4">

⭐ Featured Businesses

</h2>

<div class="row">

<?php while($biz = $featured->fetch_assoc()) { ?>

<div class="col-lg-4 mb-4">

<div class="card shadow h-100">

<?php

$logo = !empty($biz['logo'])
    ? UPLOAD_LOGOS_URL . $biz['logo']
    : DEFAULT_LOGO;

?>

<img
src="<?= $logo; ?>"
class="card-img-top"
style="height:220px;object-fit:cover;">

<div class="card-body">

<h5>

<?= e($biz['business_name']); ?>

</h5>

<p class="text-muted">

<?= e($biz['category_name']); ?>

</p>

<p>

<?= e(substr($biz['description'],0,120)); ?>...

</p>

<a
href="<?= businessUrl($biz['slug']); ?>"
class="btn btn-success">

View Business

</a>

</div>

</div>

</div>

<?php } ?>

</div>

<!-- LATEST -->

<h2 class="mt-5 mb-4">

Latest Businesses

</h2>

<div class="row">

<?php while($biz = $latest->fetch_assoc()) { ?>

<div class="col-lg-3 col-md-6 mb-4">

<div class="card h-100 shadow-sm">

<div class="card-body">

<h5>

<?= e($biz['business_name']); ?>

</h5>

<p>

<?= e($biz['category_name']); ?>

</p>

<p>

<i class="fa fa-location-dot text-danger"></i>

<?= e($biz['city']); ?>

</p>

<a
href="<?= businessUrl($biz['slug']); ?>"
class="btn btn-outline-primary btn-sm">

View

</a>

</div>

</div>

</div>

<?php } ?>

</div>

<!-- WHY CHOOSE MTAA -->

<section class="mt-5">

<div class="card shadow">

<div class="card-body p-5">

<h2 class="text-center mb-4">

Why Choose MTAA?

</h2>

<div class="row text-center">

<div class="col-md-4">

<i class="fa fa-check-circle fa-3x text-success mb-3"></i>

<h5>Verified Businesses</h5>

<p>Find businesses you can trust.</p>

</div>

<div class="col-md-4">

<i class="fa fa-location-dot fa-3x text-primary mb-3"></i>

<h5>Near You</h5>

<p>Search by city or area.</p>

</div>

<div class="col-md-4">

<i class="fa fa-phone fa-3x text-success mb-3"></i>

<h5>Contact Directly</h5>

<p>Call or WhatsApp businesses instantly.</p>

</div>

</div>

</div>

</div>

</section>

<!-- CTA -->

<section class="mt-5">

<div class="bg-success text-white rounded-4 p-5 text-center">

<h2>

Own a Business?

</h2>

<p>

Join MTAA today and reach thousands of customers.

</p>

<a
href="<?= url('register.php'); ?>"
class="btn btn-light btn-lg">

Register Your Business

</a>

</div>

</section>

<?php include 'includes/footer.php'; ?>