<?php
require_once __DIR__ . "/../includes/bootstrap.php";

$pageTitle = "Login";

include __DIR__ . "/../includes/header.php";
?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card shadow">

                <div class="card-body p-4">

                    <h2 class="text-center mb-4">
                        Login
                    </h2>

                    <?php if (!empty($_SESSION['error'])): ?>

                        <div class="alert alert-danger">

                            <?= htmlspecialchars($_SESSION['error']); ?>

                        </div>

                        <?php unset($_SESSION['error']); ?>

                    <?php endif; ?>

                    <form action="<?= BASE_URL ?>/auth/login-process.php" method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                Email Address
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                required>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-warning w-100">

                            Login

                        </button>

                    </form>

                    <hr>

                    <div class="text-center">

                        Don't have an account?

                        <a href="<?= BASE_URL ?>/auth/register.php">
                            Register
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php
include __DIR__ . "/../includes/footer.php";
?>