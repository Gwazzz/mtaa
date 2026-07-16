<?php

require_once '../../includes/bootstrap.php';

use App\Services\UserService;

if (!isAdmin()) {
    redirect(url('auth/login.php'));
}

$userService = new UserService($pdo);

$page = max(1, (int)($_GET['page'] ?? 1));
$search = trim($_GET['search'] ?? '');

$perPage = 20;

$users = $userService->getPaginated($page, $perPage, $search);

$total = $userService->count($search);

$stats = $userService->stats();

$totalPages = max(1, ceil($total / $perPage));

$pageTitle = 'Users';

include '../partials/header.php';
?>

<div class="container-fluid">

    <h1 class="mb-4">Users</h1>

    <?php include '../partials/flash.php'; ?>

    <div class="row mb-4">

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h3><?= $stats['total']; ?></h3>
                    <small>Total Users</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h3><?= $stats['owners']; ?></h3>
                    <small>Business Owners</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h3><?= $stats['admins']; ?></h3>
                    <small>Administrators</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h3><?= $stats['inactive']; ?></h3>
                    <small>Inactive</small>
                </div>
            </div>
        </div>

    </div>

    <form method="get" class="row mb-4">

        <div class="col-md-4">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search users..."
                value="<?= e($search); ?>">
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100">
                Search
            </button>
        </div>

    </form>

    <div class="card">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>

                    <tr>

                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th></th>

                    </tr>

                </thead>

                <tbody>

                <?php foreach ($users as $user): ?>

                    <tr>

                        <td><?= e($user['fullname']); ?></td>

                        <td><?= e($user['email']); ?></td>

                        <td><?= e($user['phone']); ?></td>

                        <td><?= roleBadge($user['role']); ?></td>

                        <td><?= statusBadge($user['status']); ?></td>

                        <td><?= date('d M Y', strtotime($user['created_at'])); ?></td>

                        <td>

                            <a
                                href="view.php?id=<?= $user['id']; ?>"
                                class="btn btn-sm btn-primary">
                                View
                            </a>

                            <a
                                href="edit.php?id=<?= $user['id']; ?>"
                                class="btn btn-sm btn-warning">
                                Edit
                            </a>

                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php include '../partials/footer.php'; ?>