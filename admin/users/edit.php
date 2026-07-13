<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('admin');

use App\Services\AdminService;

$pageTitle = "Edit User";

$adminService = new AdminService($pdo);

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

$user = $adminService->getUser($id);

if (!$user) {

    setFlash('danger', 'User not found.');

    header("Location:index.php");

    exit;

}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $adminService->updateUser([
        'id'       => $id,
        'fullname' => trim($_POST['fullname']),
        'phone'    => trim($_POST['phone']),
        'role'     => $_POST['role'],
        'status'   => $_POST['status']
    ]);

    setFlash(
        'success',
        'User updated successfully.'
    );

    header("Location:index.php");

    exit;

}

include '../partials/header.php';
include '../partials/sidebar.php';

?>

<div class="container-fluid p-4">

    <h2>Edit User</h2>

    <div class="card shadow-sm">

        <div class="card-body">

            <form method="post">

                <input
                    type="hidden"
                    name="id"
                    value="<?= $user['id'] ?>">

                <div class="mb-3">

                    <label class="form-label">

                        Full Name

                    </label>

                    <input
                        type="text"
                        name="fullname"
                        class="form-control"
                        value="<?= e($user['fullname']) ?>"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Email

                    </label>

                    <input
                        class="form-control"
                        value="<?= e($user['email']) ?>"
                        readonly>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Phone

                    </label>

                    <input
                        name="phone"
                        class="form-control"
                        value="<?= e($user['phone']) ?>">

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Role

                    </label>

                    <select
                        name="role"
                        class="form-select">

                        <?php

                        foreach ([
                            'admin',
                            'owner',
                            'user'
                        ] as $role):

                        ?>

                        <option
                            value="<?= $role ?>"
                            <?= $user['role']==$role?'selected':'' ?>>

                            <?= ucfirst($role) ?>

                        </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="mb-4">

                    <label class="form-label">

                        Status

                    </label>

                    <select
                        name="status"
                        class="form-select">

                        <option
                            value="active"
                            <?= $user['status']=='active'?'selected':'' ?>>

                            Active

                        </option>

                        <option
                            value="inactive"
                            <?= $user['status']=='inactive'?'selected':'' ?>>

                            Inactive

                        </option>

                    </select>

                </div>

                <button
                    class="btn btn-primary">

                    Save Changes

                </button>

                <a
                    href="index.php"
                    class="btn btn-secondary">

                    Cancel

                </a>

            </form>

        </div>

    </div>

</div>

<?php include '../partials/footer.php'; ?>