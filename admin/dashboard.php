<?php

require_once __DIR__ . '/../includes/bootstrap.php';

requireRole('admin');

use App\Services\AdminService;

$pageTitle = "Dashboard";

$admin = new AdminService($pdo);

$stats = $admin->getDashboardStats();

include 'partials/header.php';
include 'partials/sidebar.php';
include 'partials/navbar.php';
?>

<div class="container-fluid p-4">

    <h2 class="mb-4">

        Dashboard

    </h2>

    <p>

        Welcome back,

        <strong><?= e($_SESSION['fullname']); ?></strong>

    </p>

    <div class="row mt-4">

        <div class="col-md-3 mb-4">

            <div class="card shadow-sm">

                <div class="card-body">

                    <h6>Total Businesses</h6>

                    <h2><?= $stats['businesses']; ?></h2>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="card shadow-sm">

                <div class="card-body">

                    <h6>Users</h6>

                    <h2><?= $stats['users']; ?></h2>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="card shadow-sm border-warning">

                <div class="card-body">

                    <h6>Pending</h6>

                    <h2><?= $stats['pending']; ?></h2>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="card shadow-sm border-success">

                <div class="card-body">

                    <h6>Approved</h6>

                    <h2><?= $stats['approved']; ?></h2>

                </div>

            </div>

        </div>

    </div>

</div>

<?php

include 'partials/footer.php';