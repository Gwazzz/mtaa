<?php

require_once __DIR__ . "/../includes/bootstrap.php";

$pageTitle = "Create Account";

include __DIR__ . "/../includes/header.php";
?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-body p-4">

                    <h2 class="text-center mb-4">
                        Create Your Account
                    </h2>

                    <?php if (!empty($_SESSION['error'])): ?>

                        <div class="alert alert-danger">

                            <?= htmlspecialchars($_SESSION['error']); ?>

                        </div>

                        <?php unset($_SESSION['error']); ?>

                    <?php endif; ?>

                    <?php if (!empty($_SESSION['success'])): ?>

                        <div class="alert alert-success">

                            <?= htmlspecialchars($_SESSION['success']); ?>

                        </div>

                        <?php unset($_SESSION['success']); ?>

                    <?php endif; ?>

                    <form <a href="<?= BASE_URL ?>/auth/register.php">

                        <div class="mb-3">

                            <label class="form-label">
                                Full Name
                            </label>

                            <input
                                type="text"
                                name="fullname"
                                class="form-control"
                                required>

                        </div>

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
                                Phone Number
                            </label>

                            <input
                                type="text"
                                name="phone"
                                class="form-control">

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

                        <div class="mb-3">

                            <label class="form-label">
                                Confirm Password
                            </label>

                            <input
                                type="password"
                                name="confirm_password"
                                class="form-control"
                                required>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-warning w-100">

                            Create Account

                        </button>

                    </form>

                    <hr>

                    <div class="text-center">

                        Already have an account?

                        <a href="<?= BASE_URL ?>/auth/login.php">
    Login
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