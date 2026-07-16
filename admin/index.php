<?php

require_once '../includes/bootstrap.php';

use App\Services\AdminService;

requireRole('admin');

$pageTitle = 'Admin Dashboard';

$adminService = new AdminService($pdo);

$data = $adminService->getDashboardData();

$stats = $data['stats'];
$recentBusinesses = $data['recentBusinesses'];
$recentUsers = $data['recentUsers'];

include 'partials/header.php';
?>

<div class="container-fluid py-4">

    <h2 class="mb-4">
        Dashboard
    </h2>

    <div class="row g-4">

        <div class="col-lg-3 col-md-6">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <h6 class="text-muted">
                        Businesses
                    </h6>

                    <h2>
                        <?= number_format($stats['businesses']) ?>
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <h6 class="text-muted">
                        Users
                    </h6>

                    <h2>
                        <?= number_format($stats['users']) ?>
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <h6 class="text-muted">
                        Pending
                    </h6>

                    <h2 class="text-warning">
                        <?= number_format($stats['pending']) ?>
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <h6 class="text-muted">
                        Featured
                    </h6>

                    <h2 class="text-success">
                        <?= number_format($stats['featured']) ?>
                    </h2>

                </div>

            </div>

        </div>

    </div>
	<div class="row mt-5">

    <div class="col-lg-8">

        <div class="card shadow-sm">

            <div class="card-header">

                <strong>

                    Recent Businesses

                </strong>

            </div>

            <div class="table-responsive">

                <table class="table table-hover mb-0">

                    <thead>

                    <tr>

                        <th>Name</th>

                        <th>Category</th>

                        <th>Status</th>

                        <th>Date</th>

                    </tr>

                    </thead>

                    <tbody>

                    <?php foreach ($recentBusinesses as $business): ?>

                        <tr>

                            <td>

                                <?= e($business['business_name']) ?>

                            </td>

                            <td>

                                <?= e($business['category_name']) ?>

                            </td>

                            <td>

                                <?= statusBadge($business['status']) ?>

                            </td>

                            <td>

                                <?= date('d M Y', strtotime($business['created_at'])) ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>
	<div class="col-lg-4">

<div class="card shadow-sm">

<div class="card-header">

<strong>

Quick Actions

</strong>

</div>

<div class="list-group list-group-flush">

<a href="categories/create.php"
class="list-group-item">

➕ Add Category

</a>

<a href="businesses/pending.php"
class="list-group-item">

🏢 Review Businesses

</a>

<a href="users/index.php"
class="list-group-item">

👥 Manage Users

</a>

<a href="settings.php"
class="list-group-item">

⚙ Settings

</a>

</div>

</div>

</div>

</div>
<?php include 'partials/footer.php'; ?>