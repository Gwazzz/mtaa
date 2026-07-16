<?php

require_once 'includes/bootstrap.php';
require_once 'app/Services/BusinessService.php';

use App\Services\BusinessService;

$slug = $_GET['slug'] ?? '';

$service = new BusinessService($pdo);

$business = $service->findBySlug($slug);

if (!$business) {
    http_response_code(404);
    include '404.php';
    exit;
}

/*
|--------------------------------------------------------------------------
| Update Views
|--------------------------------------------------------------------------
*/
$service->incrementViews($business['id']);
$business['views']++;

/*
|--------------------------------------------------------------------------
| Page Title
|--------------------------------------------------------------------------
*/
$pageTitle = $business['business_name'];

include 'includes/header.php';

?>

<div class="container-xxl py-4">

    <!-- HERO -->
    <?php include 'components/business/hero.php'; ?>

    <div class="row g-4">

        <!-- MAIN CONTENT -->
        <div class="col-xl-8 col-lg-7">

            <?php include 'components/business/about.php'; ?>

            <?php include 'components/business/gallery.php'; ?>

            <?php include 'components/business/map.php'; ?>

            <?php include 'components/business/reviews.php'; ?>

            <?php include 'components/business/similar.php'; ?>

        </div>

        <!-- SIDEBAR -->
        <div class="col-xl-4 col-lg-5">

            <div class="sidebar-sticky">

                <?php include 'components/business/sidebar.php'; ?>

            </div>

        </div>

    </div>

</div>

<?php include 'includes/footer.php'; ?>