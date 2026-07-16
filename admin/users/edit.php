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

if (isPost()) {

    $data = [

        'fullname' => trim($_POST['fullname']),
        'email'    => trim($_POST['email']),
        'phone'    => trim($_POST['phone']),
        'role'     => $_POST['role'],
        'status'   => $_POST['status']

    ];

    $userService->update($id, $data);

    setFlash('success', 'User updated successfully.');

    redirect('view.php?id=' . $id);
}

$pageTitle = 'Edit User';

include '../partials/header.php';

?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>Edit User</h2>

        <a href="view.php?id=<?= $id ?>" class="btn btn-secondary">
            Back
        </a>

    </div>

    <?php include '../partials/flash.php'; ?>

    <div class="card">

        <div class="card-body">

            <form method="post">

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
                        type="email"
                        name="email"
                        class="form-control"
                        value="<?= e($user['email']) ?>"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Phone
                    </label>

                    <input
                        type="text"
                        name="phone"
                        class="form-control"
                        value="<?= e($user['phone']) ?>">

                </div>

                <div class="row">

                    <div class="col-md-6">

                        <label class="form-label">
                            Role
                        </label>

                        <select
                            name="role"
                            class="form-select">

                            <option value="user"
                                <?= $user['role']=='user'?'selected':'' ?>>
                                User
                            </option>

                            <option value="owner"
                                <?= $user['role']=='owner'?'selected':'' ?>>
                                Owner
                            </option>

                            <option value="admin"
                                <?= $user['role']=='admin'?'selected':'' ?>>
                                Admin
                            </option>

                        </select>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Status
                        </label>

                        <select
                            name="status"
                            class="form-select">

                            <option value="active"
                                <?= $user['status']=='active'?'selected':'' ?>>
                                Active
                            </option>

                            <option value="inactive"
                                <?= $user['status']=='inactive'?'selected':'' ?>>
                                Inactive
                            </option>

                        </select>

                    </div>

                </div>

                <div class="mt-4">

                    <button
                        class="btn btn-success">

                        Save Changes

                    </button>

                    <a
                        href="view.php?id=<?= $id ?>"
                        class="btn btn-secondary">

                        Cancel

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

<?php include '../partials/footer.php'; ?>