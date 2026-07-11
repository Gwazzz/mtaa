<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>">
            <img src="<?= BASE_URL ?>/assets/images/branding/logo.png"
                 alt="MTAA"
                 height="40"
                 class="me-2">

            MTAA
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <!-- Left Menu -->
            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/search.php">
                        Explore
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/categories.php">
                        Categories
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/locations.php">
                        Locations
                    </a>
                </li>

            </ul>

            <!-- Right Menu -->
            <ul class="navbar-nav">

                <?php if(isset($_SESSION['user_id'])): ?>

                    <li class="nav-item">

                        <a class="nav-link"
                           href="<?= BASE_URL ?>/owner/dashboard.php">

                            Dashboard

                        </a>

                    </li>

                    <li class="nav-item">

                        <a class="btn btn-outline-danger ms-2"
                           href="<?= BASE_URL ?>/auth/logout.php">

                            Logout

                        </a>

                    </li>

                <?php else: ?>

                    <li class="nav-item">

                        <a class="nav-link"
                           href="<?= BASE_URL ?>/auth/login.php">

                            Login

                        </a>

                    </li>

                    <li class="nav-item">

                        <a class="btn btn-primary ms-2"
                           href="<?= BASE_URL ?>/owner/add-business.php">

                            Register Business

                        </a>

                    </li>

                <?php endif; ?>

            </ul>

        </div>

    </div>
</nav>