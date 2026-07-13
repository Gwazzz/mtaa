<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('admin');

use App\Services\AdminService;

$pageTitle = "User Management";

$adminService = new AdminService($pdo);

$users = $adminService->getUsers();

include '../partials/header.php';
include '../partials/sidebar.php';

?>

<div class="container-fluid p-4">

    <?php include '../partials/flash.php'; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2>User Management</h2>

            <p class="text-muted mb-0">
                Manage all registered users.
            </p>

        </div>

    </div>

    <div class="card shadow-sm">

        <div class="card-body">

            <input
                id="searchBox"
                class="form-control mb-3"
                placeholder="Search users...">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                    <tr>

                        <th width="70">Avatar</th>

                        <th>Name</th>

                        <th>Email</th>

                        <th>Role</th>

                        <th>Status</th>

                        <th>Businesses</th>

                        <th>Last Login</th>

                        <th width="220">Actions</th>

                    </tr>

                    </thead>

                    <tbody id="userTable">

                    <?php foreach($users as $user): ?>

                    <tr>

                        <td>

                            <?php if(!empty($user['avatar'])): ?>

                                <img
                                    src="<?= BASE_URL ?>/uploads/avatars/<?= e($user['avatar']) ?>"
                                    class="rounded-circle"
                                    width="45"
                                    height="45">

                            <?php else: ?>

                                <i class="bi bi-person-circle fs-2"></i>

                            <?php endif; ?>

                        </td>

                        <td>

                            <strong>

                                <?= e($user['fullname']) ?>

                            </strong>

                            <br>

                            <small>

                                <?= e($user['phone']) ?>

                            </small>

                        </td>

                        <td>

                            <?= e($user['email']) ?>

                        </td>

                        <td>

                            <span class="badge bg-primary">

                                <?= ucfirst($user['role']) ?>

                            </span>

                        </td>

                        <td>

                            <?= statusBadge($user['status']) ?>

                        </td>

                        <td>

                            <?= (int)$user['businesses'] ?>

                        </td>

                        <td>

                            <?= $user['last_login'] ?: 'Never' ?>

                        </td>

                        <td>

                            <a
                                href="view.php?id=<?= $user['id'] ?>"
                                class="btn btn-info btn-sm">

                                <i class="bi bi-eye"></i>

                            </a>

                            <a
                                href="edit.php?id=<?= $user['id'] ?>"
                                class="btn btn-warning btn-sm">

                                <i class="bi bi-pencil"></i>

                            </a>

                            <?php if($user['status']=='active'): ?>

                                <a
                                    href="suspend.php?id=<?= $user['id'] ?>"
                                    class="btn btn-danger btn-sm">

                                    <i class="bi bi-slash-circle"></i>

                                </a>

                            <?php else: ?>

                                <a
                                    href="activate.php?id=<?= $user['id'] ?>"
                                    class="btn btn-success btn-sm">

                                    <i class="bi bi-check-circle"></i>

                                </a>

                            <?php endif; ?>
<a
    href="delete.php?id=<?= $user['id'] ?>"
    class="btn btn-outline-danger btn-sm"
    onclick="return confirm('Delete this user?');">

    <i class="bi bi-trash"></i>

</a>
                        </td>

                    </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<script>

document
.getElementById('searchBox')
.addEventListener('keyup', function(){

    let value = this.value.toLowerCase();

    document
    .querySelectorAll('#userTable tr')
    .forEach(function(row){

        row.style.display =
            row.innerText.toLowerCase().includes(value)
            ? ''
            : 'none';

    });

});

</script>

<?php include '../partials/footer.php'; ?>