<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('admin');

use App\Services\AdminService;

$pageTitle = "User Profile";

$adminService = new AdminService($pdo);

$id = (int)($_GET['id'] ?? 0);

$user = $adminService->getUser($id);

if (!$user) {

    setFlash('danger', 'User not found.');

    header("Location: index.php");

    exit;

}

include '../partials/header.php';
include '../partials/sidebar.php';

?>

<div class="container-fluid p-4">

    <?php include '../partials/flash.php'; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2>User Profile</h2>

            <p class="text-muted">
                View user information.
            </p>

        </div>

        <a href="index.php" class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>

            Back

        </a>

    </div>

    <div class="card shadow-sm">

        <div class="card-body">

            <div class="row">

                <div class="col-md-3 text-center">

                    <?php if(!empty($user['avatar'])): ?>

                        <img
                            src="<?= BASE_URL ?>/uploads/avatars/<?= e($user['avatar']) ?>"
                            class="rounded-circle img-fluid"
                            style="max-width:180px;">

                    <?php else: ?>

                        <i class="bi bi-person-circle"
                           style="font-size:160px;"></i>

                    <?php endif; ?>

                </div>

                <div class="col-md-9">

                    <table class="table">

                        <tr>

                            <th width="220">

                                Full Name

                            </th>

                            <td>

                                <?= e($user['fullname']) ?>

                            </td>

                        </tr>

                        <tr>

                            <th>Email</th>

                            <td>

                                <?= e($user['email']) ?>

                            </td>

                        </tr>

                        <tr>

                            <th>Phone</th>

                            <td>

                                <?= e($user['phone']) ?>

                            </td>

                        </tr>

                        <tr>

                            <th>Role</th>

                            <td>

                                <span class="badge bg-primary">

                                    <?= ucfirst($user['role']) ?>

                                </span>

                            </td>

                        </tr>

                        <tr>

                            <th>Status</th>

                            <td>

                                <?= statusBadge($user['status']) ?>

                            </td>

                        </tr>

                        <tr>

                            <th>Joined</th>

                            <td>

                                <?= e($user['created_at']) ?>

                            </td>

                        </tr>

                        <tr>

                            <th>Last Login</th>

                            <td>

                                <?= $user['last_login'] ?: 'Never' ?>

                            </td>

                        </tr>

                    </table>

                    <div class="mt-3">

                        <a
                            href="edit.php?id=<?= $user['id'] ?>"
                            class="btn btn-warning">

                            <i class="bi bi-pencil"></i>

                            Edit

                        </a>

                        <?php if($user['status']=='active'): ?>

                            <a
                                href="suspend.php?id=<?= $user['id'] ?>"
                                class="btn btn-danger">

                                Suspend

                            </a>

                        <?php else: ?>

                            <a
                                href="activate.php?id=<?= $user['id'] ?>"
                                class="btn btn-success">

                                Activate

                            </a>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include '../partials/footer.php'; ?>