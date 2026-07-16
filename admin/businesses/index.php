<?php

require_once __DIR__ . '/../../includes/bootstrap.php';
$page = max(1, (int)($_GET['page'] ?? 1));
$search = trim($_GET['search'] ?? '');
$category = (int)($_GET['category'] ?? 0);
$county = trim($_GET['county'] ?? '');
$status = trim($_GET['status'] ?? '');

use App\Services\AdminService;
use App\Services\BusinessService;
use App\Services\CategoryService;

$businessService = new BusinessService($pdo);
$categoryService = new CategoryService($pdo);

$businesses = $businessService->getPaginated(
    page: $page,
    search: $search,
    category: $category,
    county: $county,
    status: $status
);

$total = $businessService->countBusinesses(
    search: $search,
    category: $category,
    county: $county,
    status: $status
);

$categories = $categoryService->getAll();

requireRole('admin');

$pageTitle = "Pending Businesses";

$admin = new AdminService($pdo);

$status = $_GET['status'] ?? 'pending';

$businesses = $admin->getBusinessesByStatus($status);

$pageTitle = ucfirst($status) . " Businesses";

include __DIR__ . '/../partials/header.php';
include __DIR__ . '/../partials/sidebar.php';
include __DIR__ . '/../partials/navbar.php';
?>

<div class="container-fluid p-4">
<?php if (!empty($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= e($_SESSION['success']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= e($_SESSION['error']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2><?= ucfirst($status) ?> Businesses</h2>

            <p class="text-muted">

                Showing <?= ucfirst($status) ?> businesses.

            </p>

        </div>

        <span class="badge bg-warning fs-6">

            <?= count($businesses) ?> Pending

        </span>

    </div>

    <div class="card shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>

                            <th>Logo</th>
                            <th>Business</th>
                            <th>Owner</th>
                            <th>Category</th>
                            <th>County</th>
                            <th>Submitted</th>
                            <th>Status</th>
                            <th width="220">Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php if (empty($businesses)): ?>

                        <tr>

                            <td colspan="8" class="text-center text-muted py-5">

                                No pending businesses.

                            </td>

                        </tr>

                    <?php else: ?>

                        <?php foreach ($businesses as $business): ?>

                            <tr>

                                <td>

                                    <?php if (!empty($business['logo'])): ?>

                                        <img
                                            src="<?= BASE_URL ?>/uploads/logos/<?= e($business['logo']) ?>"
                                            width="60"
                                            height="60"
                                            style="object-fit:cover;border-radius:8px;">

                                    <?php else: ?>

                                        <div
                                            class="bg-light border rounded d-flex align-items-center justify-content-center"
                                            style="width:60px;height:60px;">

                                            <i class="bi bi-building fs-3"></i>

                                        </div>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <strong>

                                        <?= e($business['business_name']) ?>

                                    </strong>

                                </td>

                                <td>

                                    <?= e($business['owner_name']) ?>

                                </td>

                                <td>

                                    <?= e($business['category_name']) ?>

                                </td>

                                <td>

                                    <?= e($business['county']) ?>

                                </td>

                                <td>

                                    <?= date('d M Y', strtotime($business['created_at'])) ?>

                                </td>

                                <td>

                                    <span class="badge bg-warning">

                                        Pending

                                    </span>

                                </td>

                                <td>

                                    <a
                                        href="view.php?id=<?= $business['id'] ?>"
                                        class="btn btn-sm btn-primary">

                                        <i class="bi bi-eye"></i>

                                    </a>

                                    <a
                                        href="approve.php?id=<?= $business['id'] ?>"
                                        class="btn btn-sm btn-success">

                                        <i class="bi bi-check-lg"></i>

                                    </a>

                                    <a
                                        href="reject.php?id=<?= $business['id'] ?>"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Reject this business?')">

                                        <i class="bi bi-x-lg"></i>

                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>