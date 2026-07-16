<?php

require_once '../../includes/bootstrap.php';

use App\Services\UserService;

if (!isAdmin()) {
    redirect(url('login.php'));
}

$userService = new UserService($pdo);

$id = (int)($_GET['id'] ?? 0);

$user = $userService->findById($id);

if (!$user) {
    setFlash('danger', 'User not found.');
    redirect('index.php');
}

$businesses = $userService->getBusinesses($id);

$pageTitle = 'View User';

include '../partials/header.php';
?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>User Profile</h2>

        <a href="index.php" class="btn btn-secondary">
            Back
        </a>

    </div>

    <?php include '../partials/flash.php'; ?>

    <div class="row">

        <div class="col-lg-4">

            <div class="card">

                <div class="card-body text-center">

                    <?php if (!empty($user['avatar'])): ?>

                        <img
                            src="<?= url('uploads/avatars/'.$user['avatar']); ?>"
                            class="rounded-circle mb-3"
                            width="120">

                    <?php else: ?>

                        <img
                            src="<?= url('assets/images/default-avatar.png'); ?>"
                            class="rounded-circle mb-3"
                            width="120">

                    <?php endif; ?>

                    <h4><?= e($user['fullname']); ?></h4>

                    <?= roleBadge($user['role']); ?>

                    <?= statusBadge($user['status']); ?>

                </div>

            </div>

        </div>

        <div class="col-lg-8">

            <div class="card">

                <div class="card-body">

                    <table class="table">

                        <tr>
                            <th>Email</th>
                            <td><?= e($user['email']); ?></td>
                        </tr>

                        <tr>
                            <th>Phone</th>
                            <td><?= e($user['phone']); ?></td>
                        </tr>

                        <tr>
                            <th>Joined</th>
                            <td><?= date('d M Y', strtotime($user['created_at'])); ?></td>
                        </tr>

                        <tr>
                            <th>Last Login</th>
                            <td>
                                <?= $user['last_login']
                                    ? date('d M Y H:i', strtotime($user['last_login']))
                                    : 'Never'; ?>
                            </td>
                        </tr>

                    </table>

                    <a
                        href="edit.php?id=<?= $user['id']; ?>"
                        class="btn btn-primary">

                        Edit User

                    </a>

                </div>

            </div>

        </div>

    </div>

    <div class="card mt-4">

        <div class="card-header">

            Businesses Owned

        </div>

        <div class="table-responsive">

            <table class="table table-hover">

                <thead>

                    <tr>

                        <th>Business</th>

                        <th>Status</th>

                        <th>Created</th>

                    </tr>

                </thead>

                <tbody>

                <?php if (empty($businesses)): ?>

                    <tr>

                        <td colspan="3">

                            No businesses found.

                        </td>

                    </tr>

                <?php else: ?>

                    <?php foreach ($businesses as $business): ?>

                        <tr>

                            <td><?= e($business['business_name']); ?></td>

                            <td><?= statusBadge($business['status']); ?></td>

                            <td><?= date('d M Y', strtotime($business['created_at'])); ?></td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php include '../partials/footer.php'; ?>