<?php
$currentUser = [
    'fullname' => $_SESSION['fullname'] ?? 'Administrator',
];
?>

<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">

    <div class="container-fluid">

        <button
            class="btn btn-outline-secondary me-3"
            id="sidebarToggle">

            <i class="bi bi-list"></i>

        </button>

        <form class="d-flex flex-grow-1">

            <input
                class="form-control"
                type="search"
                placeholder="Search businesses...">

        </form>

        <ul class="navbar-nav ms-3 align-items-center">

            <li class="nav-item dropdown">

                <a
                    class="nav-link dropdown-toggle"
                    href="#"
                    role="button"
                    data-bs-toggle="dropdown">

                    <i class="bi bi-person-circle me-1"></i>

                    <?= e($currentUser['fullname']); ?>

                </a>

                <ul class="dropdown-menu dropdown-menu-end">

                    <li>

                        <a
                            class="dropdown-item"
                            href="<?= BASE_URL ?>/admin/profile.php">

                            <i class="bi bi-person"></i>

                            My Profile

                        </a>

                    </li>

                    <li><hr class="dropdown-divider"></li>

                    <li>

                        <a
                            class="dropdown-item text-danger"
                            href="<?= BASE_URL ?>/auth/logout.php">

                            <i class="bi bi-box-arrow-right"></i>

                            Logout

                        </a>

                    </li>

                </ul>

            </li>

        </ul>

    </div>

</nav>