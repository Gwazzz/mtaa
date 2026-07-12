<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

use App\Services\AdminService;

requireRole('admin');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: pending.php');
    exit;
}

$admin = new AdminService($pdo);

$business = $admin->getBusiness((int)$_GET['id']);

if (!$business) {
    $_SESSION['error'] = "Business not found.";
    header("Location: pending.php");
    exit;
}

$pageTitle = $business['business_name'];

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
            <h2><?= e($business['business_name']) ?></h2>
            <small class="text-muted">
                Submitted on <?= date('d M Y', strtotime($business['created_at'])) ?>
            </small>
        </div>

        <span class="badge bg-warning">
            <?= ucfirst($business['status']) ?>
        </span>

    </div>

    <div class="row">

        <!-- LEFT COLUMN -->
        <div class="col-lg-8">

            <div class="card shadow-sm mb-4">

                <?php if (!empty($business['cover_image'])): ?>

                    <img
                        src="<?= BASE_URL ?>/uploads/covers/<?= e($business['cover_image']) ?>"
                        class="card-img-top"
                        style="height:300px;object-fit:cover;">

                <?php endif; ?>

                <div class="card-body">

                    <h4>Description</h4>

                    <p>

                        <?= nl2br(e($business['description'])) ?>

                    </p>

                </div>

            </div>

        </div>

        <!-- RIGHT COLUMN -->
        <div class="col-lg-4">

            <div class="card shadow-sm">

                <div class="card-body">

                    <h5 class="mb-3">Business Details</h5>

                    <table class="table table-borderless">

                        <tr>
                            <th>Owner</th>
                            <td><?= e($business['owner_name']) ?></td>
                        </tr>

                        <tr>
                            <th>Email</th>
                            <td><?= e($business['owner_email']) ?></td>
                        </tr>

                        <tr>
                            <th>Category</th>
                            <td><?= e($business['category_name']) ?></td>
                        </tr>

                        <tr>
                            <th>Phone</th>
                            <td><?= e($business['phone']) ?></td>
                        </tr>

                        <tr>
                            <th>WhatsApp</th>
                            <td><?= e($business['whatsapp']) ?></td>
                        </tr>

                        <tr>
                            <th>County</th>
                            <td><?= e($business['county']) ?></td>
                        </tr>

                        <tr>
                            <th>Town</th>
                            <td><?= e($business['city']) ?></td>
                        </tr>

                        <tr>
                            <th>Area</th>
                            <td><?= e($business['area']) ?></td>
                        </tr>

                        <tr>
                            <th>Address</th>
                            <td><?= e($business['address']) ?></td>
                        </tr>

                    </table>

                    <hr>

                    <div class="d-grid gap-2">

                        <a
                            href="approve.php?id=<?= $business['id'] ?>"
                            class="btn btn-success">

                            <i class="bi bi-check-circle"></i>

                            Approve Business

                        </a>

                        <a
                            href="reject.php?id=<?= $business['id'] ?>"
                            class="btn btn-danger"
                            onclick="return confirm('Reject this business?')">

                            <i class="bi bi-x-circle"></i>

                            Reject Business

                        </a>

                        <a
                            href="suspend.php?id=<?= $business['id'] ?>"
                            class="btn btn-warning">

                            Suspend

                        </a>

                        <a
                            href="feature.php?id=<?= $business['id'] ?>"
                            class="btn btn-primary">

                            Feature

                        </a>

                        <a
                            href="verify.php?id=<?= $business['id'] ?>"
                            class="btn btn-dark">

                            Verify

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>