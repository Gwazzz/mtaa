<?php

$pageTitle = "Page Not Found";

include 'includes/header.php';
?>

<div class="container py-5 text-center">

    <h1 class="display-4">404</h1>

    <p class="lead">Sorry, the page you requested could not be found.</p>

    <a href="<?= url() ?>" class="btn btn-primary">
        Return Home
    </a>

</div>

<?php include 'includes/footer.php'; ?>